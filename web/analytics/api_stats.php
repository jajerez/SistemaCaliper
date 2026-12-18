<?php
/**
 * API privada de analítica de tráfico para SistemaCaliper (ahusa.cl).
 * Acceso EXCLUSIVO para jcjerezt@openfields.cl y juanuco.jb@gmail.com.
 */
require_once dirname(__DIR__) . '/auth/db.php';
require_once __DIR__ . '/auth_analytics.php';
require_once __DIR__ . '/schema.php';

$adminEmail = exigirAdminAnalitica($conn, true);
asegurarTablasAnalitica($conn);

$range = strtolower(trim((string) ($_GET['range'] ?? '30d')));
$bots  = strtolower(trim((string) ($_GET['bots'] ?? 'exclude')));
$export = strtolower(trim((string) ($_GET['export'] ?? '')));

$today = date('Y-m-d');
switch ($range) {
    case 'today':
        $startDate = $today;
        break;
    case '7d':
        $startDate = date('Y-m-d', strtotime('-6 days'));
        break;
    case '90d':
        $startDate = date('Y-m-d', strtotime('-89 days'));
        break;
    case 'all':
        $startDate = '2020-01-01';
        break;
    case '30d':
    default:
        $range = '30d';
        $startDate = date('Y-m-d', strtotime('-29 days'));
        break;
}

if (!in_array($bots, ['exclude', 'include', 'only'], true)) {
    $bots = 'exclude';
}

$botClause = '';
if ($bots === 'exclude') {
    $botClause = ' AND is_bot = 0';
} elseif ($bots === 'only') {
    $botClause = ' AND is_bot = 1';
}

// Exportación directa a CSV (Excel-friendly UTF-8 BOM)
if ($export === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="calyper_trafico_' . $range . '_' . date('Ymd_His') . '.csv"');
    echo "\xEF\xBB\xBF";
    $out = fopen('php://output', 'w');
    fputcsv($out, [
        'Fecha/Hora', 'Evento', 'Pagina', 'Idioma Pagina', 'Idioma Navegador',
        'Pais Codigo', 'Pais', 'Region', 'Ciudad', 'Canal', 'Referrer',
        'UTM Source', 'UTM Medium', 'UTM Campaign', 'Dispositivo', 'Navegador',
        'SO', 'Es Bot', 'Bot', 'Usuario', 'IP',
    ]);

    $sqlCsv = "SELECT created_at, event_type, page_path, page_lang, browser_lang,
                      country_code, country_name, region, city, channel, referrer_host,
                      utm_source, utm_medium, utm_campaign, device_type, browser,
                      os_name, is_bot, bot_name, username, ip_address
               FROM caliper_traffic_events
               WHERE visit_date >= ? {$botClause}
               ORDER BY id DESC
               LIMIT 5000";
    $stmt = $conn->prepare($sqlCsv);
    if ($stmt) {
        $stmt->bind_param('s', $startDate);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            fputcsv($out, array_values($row));
        }
        $stmt->close();
    }
    fclose($out);
    $conn->close();
    exit;
}

header('Content-Type: application/json; charset=utf-8');

function runQueryRows($conn, string $sql, string $types = '', array $params = []): array
{
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return [];
    }
    if ($types !== '' && !empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $res  = $stmt->get_result();
    $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    $stmt->close();
    return $rows;
}

// 1. Resumen KPI principal (tráfico filtrado)
$kpiRows = runQueryRows(
    $conn,
    "SELECT
        SUM(CASE WHEN event_type IN ('pageview','bot_crawl') THEN 1 ELSE 0 END) AS pageviews,
        COUNT(DISTINCT visitor_hash) AS unique_visitors,
        COUNT(DISTINCT CASE WHEN session_id <> '' THEN session_id ELSE visitor_hash END) AS sessions,
        COUNT(DISTINCT CASE WHEN country_code NOT IN ('XX','LO','') THEN country_code ELSE NULL END) AS countries_count,
        SUM(CASE WHEN event_type IN ('pageview','bot_crawl') AND channel IN ('Orgánico (Buscador)','IA / LLM') THEN 1 ELSE 0 END) AS organic_ai_visits,
        SUM(CASE WHEN event_type IN ('download_examples','download_templates','download_manual','download_forms','process_inventory','calc_site_index','register_click','cta_enter_app') THEN 1 ELSE 0 END) AS conversions
     FROM caliper_traffic_events
     WHERE visit_date >= ? {$botClause}",
    's',
    [$startDate]
);
$kpi = $kpiRows[0] ?? [];

// Total rastreos de bots SEO/IA en el rango (siempre visible como KPI independiente)
$botTotalRows = runQueryRows(
    $conn,
    "SELECT COUNT(*) AS bot_crawls FROM caliper_traffic_events WHERE visit_date >= ? AND is_bot = 1",
    's',
    [$startDate]
);
$botCrawls = (int) ($botTotalRows[0]['bot_crawls'] ?? 0);

// Usuarios registrados totales activos en Calyper (contexto de negocio)
$regUsersRows = runQueryRows($conn, "SELECT COUNT(*) AS total FROM usuarios WHERE is_active = 1");
$registeredUsers = (int) ($regUsersRows[0]['total'] ?? 0);

// 2. Evolución diaria
$daily = runQueryRows(
    $conn,
    "SELECT
        visit_date AS date,
        SUM(CASE WHEN event_type IN ('pageview','bot_crawl') THEN 1 ELSE 0 END) AS pageviews,
        COUNT(DISTINCT visitor_hash) AS unique_visitors,
        SUM(CASE WHEN event_type IN ('download_examples','download_templates','download_manual','process_inventory','calc_site_index','register_click','cta_enter_app') THEN 1 ELSE 0 END) AS conversions
     FROM caliper_traffic_events
     WHERE visit_date >= ? {$botClause}
     GROUP BY visit_date
     ORDER BY visit_date ASC",
    's',
    [$startDate]
);

// 3. Canales de adquisición
$byChannel = runQueryRows(
    $conn,
    "SELECT channel,
            COUNT(*) AS visits,
            COUNT(DISTINCT visitor_hash) AS unique_visitors
     FROM caliper_traffic_events
     WHERE visit_date >= ? AND event_type IN ('pageview','bot_crawl') {$botClause}
     GROUP BY channel
     ORDER BY visits DESC",
    's',
    [$startDate]
);

// 4. Top Países
$byCountry = runQueryRows(
    $conn,
    "SELECT country_code, country_name,
            COUNT(*) AS visits,
            COUNT(DISTINCT visitor_hash) AS unique_visitors
     FROM caliper_traffic_events
     WHERE visit_date >= ? AND event_type IN ('pageview','bot_crawl') {$botClause}
     GROUP BY country_code, country_name
     ORDER BY visits DESC
     LIMIT 20",
    's',
    [$startDate]
);

// 5. Top Páginas / Landings SEO
$byPage = runQueryRows(
    $conn,
    "SELECT page_path,
            MAX(page_lang) AS page_lang,
            COUNT(*) AS visits,
            COUNT(DISTINCT visitor_hash) AS unique_visitors
     FROM caliper_traffic_events
     WHERE visit_date >= ? AND event_type IN ('pageview','bot_crawl') {$botClause}
     GROUP BY page_path
     ORDER BY visits DESC
     LIMIT 20",
    's',
    [$startDate]
);

// 6. Top Referrers
$byReferrer = runQueryRows(
    $conn,
    "SELECT referrer_host, channel, COUNT(*) AS visits, COUNT(DISTINCT visitor_hash) AS unique_visitors
     FROM caliper_traffic_events
     WHERE visit_date >= ? AND event_type IN ('pageview','bot_crawl') {$botClause}
     GROUP BY referrer_host, channel
     ORDER BY visits DESC
     LIMIT 20",
    's',
    [$startDate]
);

// 7. Campañas UTM
$byUtm = runQueryRows(
    $conn,
    "SELECT utm_source, utm_medium, utm_campaign, COUNT(*) AS visits, COUNT(DISTINCT visitor_hash) AS unique_visitors
     FROM caliper_traffic_events
     WHERE visit_date >= ? AND (utm_source <> '' OR utm_campaign <> '') {$botClause}
     GROUP BY utm_source, utm_medium, utm_campaign
     ORDER BY visits DESC
     LIMIT 20",
    's',
    [$startDate]
);

// 8. Dispositivos, Navegadores e Idiomas
$byDevice = runQueryRows(
    $conn,
    "SELECT device_type, COUNT(*) AS visits
     FROM caliper_traffic_events
     WHERE visit_date >= ? AND event_type IN ('pageview','bot_crawl') {$botClause}
     GROUP BY device_type
     ORDER BY visits DESC",
    's',
    [$startDate]
);

$byLanguage = runQueryRows(
    $conn,
    "SELECT LOWER(LEFT(COALESCE(NULLIF(browser_lang,''), NULLIF(page_lang,''), 'desconocido'), 5)) AS lang,
            COUNT(*) AS visits
     FROM caliper_traffic_events
     WHERE visit_date >= ? AND event_type IN ('pageview','bot_crawl') {$botClause}
     GROUP BY lang
     ORDER BY visits DESC
     LIMIT 12",
    's',
    [$startDate]
);

// 9. Embudo de eventos / acciones clave
$byEvent = runQueryRows(
    $conn,
    "SELECT event_type, COUNT(*) AS total, COUNT(DISTINCT visitor_hash) AS unique_visitors
     FROM caliper_traffic_events
     WHERE visit_date >= ? {$botClause}
     GROUP BY event_type
     ORDER BY total DESC",
    's',
    [$startDate]
);

// 10. Actividad de Bots SEO e IA (Googlebot, Bingbot, GPTBot, PerplexityBot...)
$botActivity = runQueryRows(
    $conn,
    "SELECT COALESCE(NULLIF(bot_name,''), 'Bot') AS bot_name,
            COUNT(*) AS hits,
            COUNT(DISTINCT page_path) AS pages_crawled,
            MAX(created_at) AS last_seen
     FROM caliper_traffic_events
     WHERE visit_date >= ? AND is_bot = 1
     GROUP BY bot_name
     ORDER BY hits DESC
     LIMIT 15",
    's',
    [$startDate]
);

// 11. Últimas 60 visitas / eventos en vivo
$recent = runQueryRows(
    $conn,
    "SELECT id, created_at, event_type, page_path, page_lang, browser_lang,
            country_code, country_name, city, channel, referrer_host,
            utm_source, utm_campaign, device_type, browser, os_name,
            is_bot, bot_name, username, ip_address, meta_json
     FROM caliper_traffic_events
     WHERE visit_date >= ? {$botClause}
     ORDER BY id DESC
     LIMIT 60",
    's',
    [$startDate]
);

// 12. Referencia histórica de la tabla antigua visitas_diarias (si existe)
$legacyRows = [];
$chkLegacy = @$conn->query("SHOW TABLES LIKE 'visitas_diarias'");
if ($chkLegacy && $chkLegacy->num_rows > 0) {
    $legacyRows = runQueryRows(
        $conn,
        "SELECT tipo_visita, SUM(cantidad) AS total
         FROM visitas_diarias
         WHERE aplicacion = 'CalyperAhusa'
         GROUP BY tipo_visita
         ORDER BY total DESC"
    );
}

$conn->close();

echo json_encode([
    'success' => true,
    'admin'   => $adminEmail,
    'filters' => [
        'range'     => $range,
        'startDate' => $startDate,
        'endDate'   => $today,
        'bots'      => $bots,
    ],
    'summary' => [
        'pageviews'          => (int) ($kpi['pageviews'] ?? 0),
        'uniqueVisitors'     => (int) ($kpi['unique_visitors'] ?? 0),
        'sessions'           => (int) ($kpi['sessions'] ?? 0),
        'countriesCount'     => (int) ($kpi['countries_count'] ?? 0),
        'organicAndAiVisits' => (int) ($kpi['organic_ai_visits'] ?? 0),
        'conversions'        => (int) ($kpi['conversions'] ?? 0),
        'botCrawls'          => $botCrawls,
        'registeredUsers'    => $registeredUsers,
    ],
    'daily'       => $daily,
    'byChannel'   => $byChannel,
    'byCountry'   => $byCountry,
    'byPage'      => $byPage,
    'byReferrer'  => $byReferrer,
    'byUtm'       => $byUtm,
    'byDevice'    => $byDevice,
    'byLanguage'  => $byLanguage,
    'byEvent'     => $byEvent,
    'botActivity' => $botActivity,
    'recent'      => $recent,
    'legacy'      => $legacyRows,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
