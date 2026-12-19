<?php
/**
 * API privada de analítica de tráfico para SistemaCaliper (ahusa.cl).
 * Acceso EXCLUSIVO para jcjerezt@openfields.cl y juanuco.jb@gmail.com.
 * Soporta filtros cruzados interactivos estilo Power BI (canal, país, dispositivo,
 * idioma, página, evento, fecha exacta y tipo de usuario) excluyendo tráfico propio de admins.
 */
require_once dirname(__DIR__) . '/auth/db.php';
require_once __DIR__ . '/auth_analytics.php';
require_once __DIR__ . '/schema.php';

$adminEmail = exigirAdminAnalitica($conn, true);
asegurarTablasAnalitica($conn);

$range    = strtolower(trim((string) ($_GET['range'] ?? '30d')));
$bots     = strtolower(trim((string) ($_GET['bots'] ?? 'exclude')));
$export   = strtolower(trim((string) ($_GET['export'] ?? '')));

// Filtros cruzados interactivos (Power BI)
$fChannel  = trim((string) ($_GET['channel'] ?? ''));
$fCountry  = strtoupper(trim((string) ($_GET['country'] ?? '')));
$fDevice   = trim((string) ($_GET['device'] ?? ''));
$fLang     = strtolower(trim((string) ($_GET['lang'] ?? '')));
$fPage     = trim((string) ($_GET['page'] ?? ''));
$fEvent    = trim((string) ($_GET['event'] ?? ''));
$fDate     = trim((string) ($_GET['date'] ?? ''));
$fUserType = strtolower(trim((string) ($_GET['user_type'] ?? ''))); // '' | 'anonymous' | 'registered'

if ($fDate !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $fDate)) {
    $fDate = '';
}
if ($fCountry !== '' && !preg_match('/^[A-Z]{2}$/', $fCountry)) {
    $fCountry = '';
}
if (!in_array($fUserType, ['', 'anonymous', 'registered'], true)) {
    $fUserType = '';
}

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

// Excluir únicamente tráfico generado por las cuentas administradoras (nunca por IP ni computador;
// conserva tráfico anónimo/invitado y de cualquier otro usuario registrado).
$adminIds        = obtenerIdentificadoresAdmins($conn);
$escapedAdmins   = array_map(static fn($id) => "'" . $conn->real_escape_string($id) . "'", $adminIds);
$adminUserClause = !empty($escapedAdmins)
    ? ' AND LOWER(username) NOT IN (' . implode(',', $escapedAdmins) . ')'
    : '';

/**
 * Construye dinámicamente cláusula WHERE + tipos + parámetros para soportar cross-filtering.
 * Permite omitir la dimensión propia en el widget que la muestra si se desea, o aplicarla en todos.
 */
function buildFilterWhere(array $opts): array
{
    $where  = ['visit_date >= ?'];
    $types  = 's';
    $params = [$opts['startDate']];

    if ($opts['bots'] === 'exclude') {
        $where[] = 'is_bot = 0';
    } elseif ($opts['bots'] === 'only') {
        $where[] = 'is_bot = 1';
    }

    if ($opts['fChannel'] !== '') {
        $where[]  = 'channel = ?';
        $types   .= 's';
        $params[] = $opts['fChannel'];
    }
    if ($opts['fCountry'] !== '') {
        $where[]  = 'country_code = ?';
        $types   .= 's';
        $params[] = $opts['fCountry'];
    }
    if ($opts['fDevice'] !== '') {
        $where[]  = 'device_type = ?';
        $types   .= 's';
        $params[] = $opts['fDevice'];
    }
    if ($opts['fLang'] !== '') {
        $where[]  = "LOWER(LEFT(COALESCE(NULLIF(browser_lang,''), NULLIF(page_lang,''), 'desconocido'), 5)) = ?";
        $types   .= 's';
        $params[] = $opts['fLang'];
    }
    if ($opts['fPage'] !== '') {
        $where[]  = 'page_path = ?';
        $types   .= 's';
        $params[] = $opts['fPage'];
    }
    if ($opts['fEvent'] !== '') {
        $where[]  = 'event_type = ?';
        $types   .= 's';
        $params[] = $opts['fEvent'];
    }
    if ($opts['fDate'] !== '') {
        $where[]  = 'visit_date = ?';
        $types   .= 's';
        $params[] = $opts['fDate'];
    }
    if ($opts['fUserType'] === 'anonymous') {
        $where[] = "(username IS NULL OR username = '')";
    } elseif ($opts['fUserType'] === 'registered') {
        $where[] = "(username IS NOT NULL AND username <> '')";
    }

    $sqlWhere = implode(' AND ', $where) . $opts['adminUserClause'];
    return [$sqlWhere, $types, $params];
}

$filterOpts = [
    'startDate'       => $startDate,
    'bots'            => $bots,
    'adminUserClause' => $adminUserClause,
    'fChannel'        => $fChannel,
    'fCountry'        => $fCountry,
    'fDevice'         => $fDevice,
    'fLang'           => $fLang,
    'fPage'           => $fPage,
    'fEvent'          => $fEvent,
    'fDate'           => $fDate,
    'fUserType'       => $fUserType,
];

[$whereAll, $typesAll, $paramsAll] = buildFilterWhere($filterOpts);

// Cuando el usuario filtra explícitamente por un evento (ej. download_examples),
// los gráficos por canal/país/dispositivo/página deben mostrar ese evento en vez de restringirse solo a pageview.
$pageviewOnlyCondition = ($fEvent === '') ? " AND event_type IN ('pageview','bot_crawl')" : '';

// Exportación directa a CSV respetando TODOS los filtros activos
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
               WHERE {$whereAll}
               ORDER BY id DESC
               LIMIT 5000";
    $stmt = $conn->prepare($sqlCsv);
    if ($stmt) {
        $stmt->bind_param($typesAll, ...$paramsAll);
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

// 1. Resumen KPI principal (con todos los filtros activos)
$kpiRows = runQueryRows(
    $conn,
    "SELECT
        SUM(CASE WHEN " . ($fEvent === '' ? "event_type IN ('pageview','bot_crawl')" : "1=1") . " THEN 1 ELSE 0 END) AS pageviews,
        COUNT(DISTINCT visitor_hash) AS unique_visitors,
        COUNT(DISTINCT CASE WHEN session_id <> '' THEN session_id ELSE visitor_hash END) AS sessions,
        COUNT(DISTINCT CASE WHEN country_code NOT IN ('XX','LO','') THEN country_code ELSE NULL END) AS countries_count,
        SUM(CASE WHEN " . ($fEvent === '' ? "event_type IN ('pageview','bot_crawl') AND " : "") . "channel IN ('Orgánico (Buscador)','IA / LLM') THEN 1 ELSE 0 END) AS organic_ai_visits,
        SUM(CASE WHEN event_type IN ('download_examples','download_templates','download_manual','download_forms','process_inventory','calc_site_index','register_click','cta_enter_app') THEN 1 ELSE 0 END) AS conversions
     FROM caliper_traffic_events
     WHERE {$whereAll}",
    $typesAll,
    $paramsAll
);
$kpi = $kpiRows[0] ?? [];

// Total rastreos de bots SEO/IA en el período (excluye siempre admins, independiente del filtro bots)
$botTotalRows = runQueryRows(
    $conn,
    "SELECT COUNT(*) AS bot_crawls FROM caliper_traffic_events WHERE visit_date >= ? AND is_bot = 1 {$adminUserClause}",
    's',
    [$startDate]
);
$botCrawls = (int) ($botTotalRows[0]['bot_crawls'] ?? 0);

// Usuarios registrados totales activos en Calyper (excluyendo admins para contar prospectos reales)
$regUsersRows = runQueryRows(
    $conn,
    "SELECT COUNT(*) AS total FROM usuarios WHERE is_active = 1"
    . (!empty($escapedAdmins) ? " AND LOWER(email) NOT IN (" . implode(',', $escapedAdmins) . ") AND LOWER(username) NOT IN (" . implode(',', $escapedAdmins) . ")" : "")
);
$registeredUsers = (int) ($regUsersRows[0]['total'] ?? 0);

// 2. Evolución diaria
$daily = runQueryRows(
    $conn,
    "SELECT
        visit_date AS date,
        SUM(CASE WHEN " . ($fEvent === '' ? "event_type IN ('pageview','bot_crawl')" : "1=1") . " THEN 1 ELSE 0 END) AS pageviews,
        COUNT(DISTINCT visitor_hash) AS unique_visitors,
        SUM(CASE WHEN event_type IN ('download_examples','download_templates','download_manual','process_inventory','calc_site_index','register_click','cta_enter_app') THEN 1 ELSE 0 END) AS conversions
     FROM caliper_traffic_events
     WHERE {$whereAll}
     GROUP BY visit_date
     ORDER BY visit_date ASC",
    $typesAll,
    $paramsAll
);

// 3. Canales de adquisición
$byChannel = runQueryRows(
    $conn,
    "SELECT channel,
            COUNT(*) AS visits,
            COUNT(DISTINCT visitor_hash) AS unique_visitors
     FROM caliper_traffic_events
     WHERE {$whereAll} {$pageviewOnlyCondition}
     GROUP BY channel
     ORDER BY visits DESC",
    $typesAll,
    $paramsAll
);

// 4. Tipo de visitante (Anónimo/Invitado vs Otros usuarios registrados — admins excluidos)
$byUserType = runQueryRows(
    $conn,
    "SELECT
        CASE WHEN username IS NULL OR username = '' THEN 'anonymous' ELSE 'registered' END AS user_type,
        COUNT(*) AS visits,
        COUNT(DISTINCT visitor_hash) AS unique_visitors
     FROM caliper_traffic_events
     WHERE {$whereAll} {$pageviewOnlyCondition}
     GROUP BY user_type
     ORDER BY visits DESC",
    $typesAll,
    $paramsAll
);

// 5. Top Países
$byCountry = runQueryRows(
    $conn,
    "SELECT country_code, country_name,
            COUNT(*) AS visits,
            COUNT(DISTINCT visitor_hash) AS unique_visitors
     FROM caliper_traffic_events
     WHERE {$whereAll} {$pageviewOnlyCondition}
     GROUP BY country_code, country_name
     ORDER BY visits DESC
     LIMIT 20",
    $typesAll,
    $paramsAll
);

// 6. Top Páginas / Landings SEO
$byPage = runQueryRows(
    $conn,
    "SELECT page_path,
            MAX(page_lang) AS page_lang,
            COUNT(*) AS visits,
            COUNT(DISTINCT visitor_hash) AS unique_visitors
     FROM caliper_traffic_events
     WHERE {$whereAll} {$pageviewOnlyCondition}
     GROUP BY page_path
     ORDER BY visits DESC
     LIMIT 20",
    $typesAll,
    $paramsAll
);

// 7. Top Referrers
$byReferrer = runQueryRows(
    $conn,
    "SELECT referrer_host, channel, COUNT(*) AS visits, COUNT(DISTINCT visitor_hash) AS unique_visitors
     FROM caliper_traffic_events
     WHERE {$whereAll} {$pageviewOnlyCondition}
     GROUP BY referrer_host, channel
     ORDER BY visits DESC
     LIMIT 20",
    $typesAll,
    $paramsAll
);

// 8. Campañas UTM
$byUtm = runQueryRows(
    $conn,
    "SELECT utm_source, utm_medium, utm_campaign, COUNT(*) AS visits, COUNT(DISTINCT visitor_hash) AS unique_visitors
     FROM caliper_traffic_events
     WHERE {$whereAll} AND (utm_source <> '' OR utm_campaign <> '')
     GROUP BY utm_source, utm_medium, utm_campaign
     ORDER BY visits DESC
     LIMIT 20",
    $typesAll,
    $paramsAll
);

// 9. Dispositivos e Idiomas
$byDevice = runQueryRows(
    $conn,
    "SELECT device_type, COUNT(*) AS visits
     FROM caliper_traffic_events
     WHERE {$whereAll} {$pageviewOnlyCondition}
     GROUP BY device_type
     ORDER BY visits DESC",
    $typesAll,
    $paramsAll
);

$byLanguage = runQueryRows(
    $conn,
    "SELECT LOWER(LEFT(COALESCE(NULLIF(browser_lang,''), NULLIF(page_lang,''), 'desconocido'), 5)) AS lang,
            COUNT(*) AS visits
     FROM caliper_traffic_events
     WHERE {$whereAll} {$pageviewOnlyCondition}
     GROUP BY lang
     ORDER BY visits DESC
     LIMIT 12",
    $typesAll,
    $paramsAll
);

// 10. Embudo de eventos / acciones clave
$byEvent = runQueryRows(
    $conn,
    "SELECT event_type, COUNT(*) AS total, COUNT(DISTINCT visitor_hash) AS unique_visitors
     FROM caliper_traffic_events
     WHERE {$whereAll}
     GROUP BY event_type
     ORDER BY total DESC",
    $typesAll,
    $paramsAll
);

// 11. Actividad de Bots SEO e IA (Googlebot, Bingbot, GPTBot, PerplexityBot...)
$botActivity = runQueryRows(
    $conn,
    "SELECT COALESCE(NULLIF(bot_name,''), 'Bot') AS bot_name,
            COUNT(*) AS hits,
            COUNT(DISTINCT page_path) AS pages_crawled,
            MAX(created_at) AS last_seen
     FROM caliper_traffic_events
     WHERE visit_date >= ? AND is_bot = 1 {$adminUserClause}
     GROUP BY bot_name
     ORDER BY hits DESC
     LIMIT 15",
    's',
    [$startDate]
);

// 12. Últimas 60 visitas / eventos en vivo
$recent = runQueryRows(
    $conn,
    "SELECT id, created_at, event_type, page_path, page_lang, browser_lang,
            country_code, country_name, city, channel, referrer_host,
            utm_source, utm_campaign, device_type, browser, os_name,
            is_bot, bot_name, username, ip_address, meta_json
     FROM caliper_traffic_events
     WHERE {$whereAll}
     ORDER BY id DESC
     LIMIT 60",
    $typesAll,
    $paramsAll
);

$conn->close();

echo json_encode([
    'success' => true,
    'admin'   => $adminEmail,
    'filters' => [
        'range'     => $range,
        'startDate' => $startDate,
        'endDate'   => $today,
        'bots'      => $bots,
        'channel'   => $fChannel,
        'country'   => $fCountry,
        'device'    => $fDevice,
        'lang'      => $fLang,
        'page'      => $fPage,
        'event'     => $fEvent,
        'date'      => $fDate,
        'user_type' => $fUserType,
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
    'byUserType'  => $byUserType,
    'byCountry'   => $byCountry,
    'byPage'      => $byPage,
    'byReferrer'  => $byReferrer,
    'byUtm'       => $byUtm,
    'byDevice'    => $byDevice,
    'byLanguage'  => $byLanguage,
    'byEvent'     => $byEvent,
    'botActivity' => $botActivity,
    'recent'      => $recent,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
