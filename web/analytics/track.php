<?php
/**
 * Endpoint público de registro de tráfico y eventos de SistemaCaliper (ahusa.cl).
 * Guarda cada visita/acción en MySQL (caliper_traffic_events) con país, idioma, origen y UTM.
 */
require_once dirname(__DIR__) . '/auth/security.php';
iniciarSesionSegura();
require_once __DIR__ . '/schema.php';
require_once __DIR__ . '/auth_analytics.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
    exit;
}

try {
    verificarRateLimit('traffic_track', 150, 300);
} catch (Exception $e) {
    http_response_code(429);
    echo json_encode(['success' => false, 'error' => 'Límite temporal alcanzado']);
    exit;
}

require dirname(__DIR__) . '/auth/db.php';
if (!isset($conn) || !$conn || (isset($conn->connect_error) && $conn->connect_error)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Sin conexión a base de datos']);
    exit;
}

// No registrar el tráfico propio de las cuentas administradoras (solo por usuario autenticado, nunca por IP)
if (esAdminAnalitica($conn)) {
    $conn->close();
    echo json_encode(['success' => true, 'ignored' => 'admin_user']);
    exit;
}

asegurarTablasAnalitica($conn);

$rawBody = file_get_contents('php://input');
$payload = json_decode((string) $rawBody, true);
if (!is_array($payload)) {
    $payload = $_POST;
}

$allowedEvents = [
    'pageview',
    'click_demo',
    'download_examples',
    'download_templates',
    'download_manual',
    'download_forms',
    'process_inventory',
    'calc_site_index',
    'cta_enter_app',
    'login_click',
    'register_click',
    'tab_switch',
    'outbound_click',
];

$eventType = trim((string) ($payload['event_type'] ?? 'pageview'));
if (!in_array($eventType, $allowedEvents, true)) {
    $eventType = 'pageview';
}

$ip          = obtenerIpCliente();
$ua          = (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
$deviceInfo  = detectarBotYDispositivo($ua);
$visitDate   = date('Y-m-d');
$visitorHash = substr(hash('sha256', $ip . '|' . $ua), 0, 16);
$sessionId   = substr(preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($payload['session_id'] ?? '')), 0, 64);

$pagePath    = substr(trim((string) ($payload['page_path'] ?? '/')), 0, 255) ?: '/';
$pageLang    = substr(strtolower(trim((string) ($payload['page_lang'] ?? ''))), 0, 12);
$browserLang = substr(trim((string) ($payload['browser_lang'] ?? ($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''))), 0, 32);
if (str_contains($browserLang, ',')) {
    $browserLang = substr(explode(',', $browserLang)[0], 0, 32);
}

$refUrl      = substr(trim((string) ($payload['referrer_url'] ?? '')), 0, 500);
$refHost     = extraerHostReferrer($refUrl);
$utmSource   = substr(trim((string) ($payload['utm_source'] ?? '')), 0, 100);
$utmMedium   = substr(trim((string) ($payload['utm_medium'] ?? '')), 0, 100);
$utmCampaign = substr(trim((string) ($payload['utm_campaign'] ?? '')), 0, 120);
$utmTerm     = substr(trim((string) ($payload['utm_term'] ?? '')), 0, 120);
$screenRes   = substr(preg_replace('/[^0-9x]/', '', (string) ($payload['screen_res'] ?? '')), 0, 24);
$channel     = $deviceInfo['is_bot'] === 1 ? 'Bot / Rastreador' : clasificarCanal($refHost, $utmSource, $utmMedium);
$username    = substr(trim((string) ($_SESSION['username'] ?? '')), 0, 80);

$metaRaw  = $payload['meta'] ?? null;
$metaJson = null;
if (is_array($metaRaw) && !empty($metaRaw)) {
    $encoded = json_encode($metaRaw, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if (is_string($encoded)) {
        $metaJson = substr($encoded, 0, 1000);
    }
}

$geo = resolverGeoIp($conn, $ip, $deviceInfo['is_bot'] === 0);

$stmt = $conn->prepare(
    "INSERT INTO caliper_traffic_events
     (visit_date, visitor_hash, session_id, ip_address, event_type, page_path, page_lang, browser_lang,
      country_code, country_name, region, city, referrer_host, referrer_url, channel,
      utm_source, utm_medium, utm_campaign, utm_term, device_type, browser, os_name, screen_res,
      is_bot, bot_name, username, meta_json)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);

if (!$stmt) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Error preparando inserción']);
    $conn->close();
    exit;
}

$isBotInt = (int) $deviceInfo['is_bot'];
$stmt->bind_param(
    'sssssssssssssssssssssssisss',
    $visitDate,
    $visitorHash,
    $sessionId,
    $ip,
    $eventType,
    $pagePath,
    $pageLang,
    $browserLang,
    $geo['country_code'],
    $geo['country_name'],
    $geo['region'],
    $geo['city'],
    $refHost,
    $refUrl,
    $channel,
    $utmSource,
    $utmMedium,
    $utmCampaign,
    $utmTerm,
    $deviceInfo['device_type'],
    $deviceInfo['browser'],
    $deviceInfo['os_name'],
    $screenRes,
    $isBotInt,
    $deviceInfo['bot_name'],
    $username,
    $metaJson
);

$ok = $stmt->execute();
$stmt->close();
$conn->close();

echo json_encode(['success' => (bool) $ok]);
