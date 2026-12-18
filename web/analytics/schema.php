<?php
/**
 * Esquema MySQL auto-creado + utilidades de detección de bots, canales, dispositivos y geolocalización IP.
 */

function asegurarTablasAnalitica($conn): void
{
    static $ready = false;
    if ($ready || !$conn) {
        return;
    }

    $sqlEvents = "CREATE TABLE IF NOT EXISTS caliper_traffic_events (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        visit_date DATE NOT NULL,
        visitor_hash CHAR(16) NOT NULL,
        session_id VARCHAR(64) NOT NULL DEFAULT '',
        ip_address VARCHAR(45) NOT NULL DEFAULT '',
        event_type VARCHAR(40) NOT NULL DEFAULT 'pageview',
        page_path VARCHAR(255) NOT NULL DEFAULT '/',
        page_lang VARCHAR(12) NOT NULL DEFAULT '',
        browser_lang VARCHAR(32) NOT NULL DEFAULT '',
        country_code CHAR(2) NOT NULL DEFAULT 'XX',
        country_name VARCHAR(80) NOT NULL DEFAULT 'Desconocido',
        region VARCHAR(80) NOT NULL DEFAULT '',
        city VARCHAR(80) NOT NULL DEFAULT '',
        referrer_host VARCHAR(120) NOT NULL DEFAULT 'directo',
        referrer_url VARCHAR(500) NOT NULL DEFAULT '',
        channel VARCHAR(32) NOT NULL DEFAULT 'Directo',
        utm_source VARCHAR(100) NOT NULL DEFAULT '',
        utm_medium VARCHAR(100) NOT NULL DEFAULT '',
        utm_campaign VARCHAR(120) NOT NULL DEFAULT '',
        utm_term VARCHAR(120) NOT NULL DEFAULT '',
        device_type VARCHAR(20) NOT NULL DEFAULT 'Desktop',
        browser VARCHAR(40) NOT NULL DEFAULT 'Otro',
        os_name VARCHAR(40) NOT NULL DEFAULT 'Otro',
        screen_res VARCHAR(24) NOT NULL DEFAULT '',
        is_bot TINYINT(1) NOT NULL DEFAULT 0,
        bot_name VARCHAR(60) NOT NULL DEFAULT '',
        username VARCHAR(80) NOT NULL DEFAULT '',
        meta_json TEXT NULL,
        INDEX idx_visit_date (visit_date),
        INDEX idx_created_at (created_at),
        INDEX idx_event_bot_date (is_bot, event_type, visit_date),
        INDEX idx_country (country_code),
        INDEX idx_channel (channel),
        INDEX idx_visitor_date (visitor_hash, visit_date),
        INDEX idx_page_path (page_path(100))
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    $sqlGeo = "CREATE TABLE IF NOT EXISTS caliper_ip_geo_cache (
        ip_address VARCHAR(45) NOT NULL PRIMARY KEY,
        country_code CHAR(2) NOT NULL DEFAULT 'XX',
        country_name VARCHAR(80) NOT NULL DEFAULT 'Desconocido',
        region VARCHAR(80) NOT NULL DEFAULT '',
        city VARCHAR(80) NOT NULL DEFAULT '',
        isp VARCHAR(120) NOT NULL DEFAULT '',
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    @$conn->query($sqlEvents);
    @$conn->query($sqlGeo);
    $ready = true;
}

function detectarBotYDispositivo(string $ua): array
{
    $uaLow = strtolower($ua);

    $botPatterns = [
        'googlebot'       => 'Googlebot',
        'bingbot'         => 'Bingbot',
        'gptbot'          => 'GPTBot (OpenAI)',
        'oai-searchbot'   => 'OAI-SearchBot',
        'chatgpt-user'    => 'ChatGPT-User',
        'perplexitybot'   => 'PerplexityBot',
        'claudebot'       => 'ClaudeBot',
        'anthropic-ai'    => 'Anthropic-AI',
        'duckduckbot'     => 'DuckDuckBot',
        'yandexbot'       => 'YandexBot',
        'baiduspider'     => 'Baiduspider',
        'facebookexternalhit' => 'FacebookBot',
        'linkedinbot'     => 'LinkedInBot',
        'whatsapp'        => 'WhatsAppPreview',
        'twitterbot'      => 'TwitterBot',
        'ahrefsbot'       => 'AhrefsBot',
        'semrushbot'      => 'SemrushBot',
        'applebot'        => 'Applebot',
        'slurp'           => 'YahooSlurp',
        'headlesschrome'  => 'HeadlessBot',
        'python-requests' => 'PythonBot',
        'curl/'           => 'Curl',
        'wget/'           => 'Wget',
    ];

    foreach ($botPatterns as $needle => $label) {
        if ($needle !== '' && str_contains($uaLow, $needle)) {
            return [
                'is_bot'      => 1,
                'bot_name'    => $label,
                'device_type' => 'Bot',
                'browser'     => $label,
                'os_name'     => 'Bot',
            ];
        }
    }

    if (preg_match('/\b(bot|crawler|spider|scraper|uptime|monitor)\b/i', $ua)) {
        return [
            'is_bot'      => 1,
            'bot_name'    => 'Otro Bot',
            'device_type' => 'Bot',
            'browser'     => 'Bot',
            'os_name'     => 'Bot',
        ];
    }

    $device = 'Desktop';
    if (preg_match('/ipad|tablet|playbook|silk/i', $ua)) {
        $device = 'Tablet';
    } elseif (preg_match('/mobile|android|iphone|ipod|blackberry|iemobile|opera mini/i', $ua)) {
        $device = 'Mobile';
    }

    $browser = 'Otro';
    if (str_contains($uaLow, 'edg/')) {
        $browser = 'Edge';
    } elseif (str_contains($uaLow, 'opr/') || str_contains($uaLow, 'opera')) {
        $browser = 'Opera';
    } elseif (str_contains($uaLow, 'chrome/') && !str_contains($uaLow, 'chromium')) {
        $browser = 'Chrome';
    } elseif (str_contains($uaLow, 'firefox/')) {
        $browser = 'Firefox';
    } elseif (str_contains($uaLow, 'safari/') && !str_contains($uaLow, 'chrome')) {
        $browser = 'Safari';
    }

    $os = 'Otro';
    if (str_contains($uaLow, 'android')) {
        $os = 'Android';
    } elseif (preg_match('/iphone|ipad|ipod/i', $ua)) {
        $os = 'iOS';
    } elseif (str_contains($uaLow, 'windows')) {
        $os = 'Windows';
    } elseif (str_contains($uaLow, 'mac os') || str_contains($uaLow, 'macintosh')) {
        $os = 'macOS';
    } elseif (str_contains($uaLow, 'linux')) {
        $os = 'Linux';
    }

    return [
        'is_bot'      => 0,
        'bot_name'    => '',
        'device_type' => $device,
        'browser'     => $browser,
        'os_name'     => $os,
    ];
}

function extraerHostReferrer(string $refUrl): string
{
    $refUrl = trim($refUrl);
    if ($refUrl === '') {
        return 'directo';
    }
    $host = parse_url($refUrl, PHP_URL_HOST);
    if (!is_string($host) || $host === '') {
        return 'directo';
    }
    $host = strtolower(preg_replace('/^www\./i', '', $host));
    if ($host === 'ahusa.cl') {
        return 'interno (ahusa.cl)';
    }
    return substr($host, 0, 120);
}

function clasificarCanal(string $refHost, string $utmSource, string $utmMedium): string
{
    $refLow = strtolower($refHost);
    $srcLow = strtolower($utmSource);
    $medLow = strtolower($utmMedium);

    if ($refLow === 'interno (ahusa.cl)' && $srcLow === '') {
        return 'Interno';
    }

    // IA / Motores de respuesta LLM
    if (preg_match('/(chatgpt\.com|openai\.com|perplexity\.ai|claude\.ai|gemini\.google|copilot\.microsoft|you\.com)/i', $refLow . ' ' . $srcLow)) {
        return 'IA / LLM';
    }

    // Buscadores orgánicos
    if (preg_match('/(^|\.)(google\.|bing\.com|duckduckgo\.com|yahoo\.com|ecosia\.org|yandex\.|baidu\.com|search\.brave\.com)/i', $refLow)) {
        if (preg_match('/(cpc|ppc|paid|ads)/i', $medLow)) {
            return 'Publicidad (Ads)';
        }
        return 'Orgánico (Buscador)';
    }

    // Redes sociales
    if (preg_match('/(linkedin\.com|lnkd\.in|facebook\.com|fb\.com|instagram\.com|youtube\.com|youtu\.be|t\.co|twitter\.com|x\.com|tiktok\.com|reddit\.com|whatsapp)/i', $refLow . ' ' . $srcLow)) {
        return 'Redes Sociales';
    }

    if ($srcLow !== '') {
        if ($srcLow === 'seo') {
            return 'Orgánico (Buscador)';
        }
        return 'Campaña UTM';
    }

    if ($refLow !== '' && $refLow !== 'directo' && $refLow !== 'interno (ahusa.cl)') {
        return 'Referido';
    }

    return 'Directo';
}

function esIpPrivadaOReservada(string $ip): bool
{
    if (!filter_var($ip, FILTER_VALIDATE_IP)) {
        return true;
    }
    // Bloquear rangos privados/reservados y también CGNAT Tailscale (100.64.0.0/10)
    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
        return true;
    }
    if (preg_match('/^100\.(6[4-9]|[7-9]\d|1[01]\d|12[0-7])\./', $ip)) {
        return true;
    }
    return false;
}

function resolverGeoIp($conn, string $ip, bool $permitirLookupExterno = true): array
{
    $default = [
        'country_code' => 'XX',
        'country_name' => 'Desconocido',
        'region'       => '',
        'city'         => '',
    ];

    if (esIpPrivadaOReservada($ip)) {
        return [
            'country_code' => 'LO',
            'country_name' => 'Red Local / VPN',
            'region'       => '',
            'city'         => 'Interno',
        ];
    }

    // 1. Revisar caché MySQL (vigencia 30 días)
    if ($conn) {
        $stmt = $conn->prepare(
            "SELECT country_code, country_name, region, city
             FROM caliper_ip_geo_cache
             WHERE ip_address = ? AND updated_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
             LIMIT 1"
        );
        if ($stmt) {
            $stmt->bind_param('s', $ip);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res && ($row = $res->fetch_assoc())) {
                $stmt->close();
                return [
                    'country_code' => (string) ($row['country_code'] ?: 'XX'),
                    'country_name' => (string) ($row['country_name'] ?: 'Desconocido'),
                    'region'       => (string) ($row['region'] ?? ''),
                    'city'         => (string) ($row['city'] ?? ''),
                ];
            }
            $stmt->close();
        }
    }

    // 2. Cabecera Cloudflare si existiera en el futuro
    $cfCountry = strtoupper(trim((string) ($_SERVER['HTTP_CF_IPCOUNTRY'] ?? '')));
    if (preg_match('/^[A-Z]{2}$/', $cfCountry) && $cfCountry !== 'XX') {
        $default['country_code'] = $cfCountry;
        $default['country_name'] = $cfCountry;
    }

    if (!$permitirLookupExterno) {
        return $default;
    }

    // 3. Consulta HTTPS gratuita y liviana con timeout corto (1.5s) a ipwho.is + caché 30 días
    $url = 'https://ipwho.is/' . rawurlencode($ip) . '?fields=success,country,country_code,region,city,connection';
    $raw = '';
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT_MS => 1200,
            CURLOPT_TIMEOUT_MS => 1800,
            CURLOPT_USERAGENT => 'OpenFields-Calyper-Analytics/1.0',
        ]);
        $resp = @curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if (is_string($resp) && $code === 200) {
            $raw = $resp;
        }
    } else {
        $ctx = stream_context_create([
            'http' => ['timeout' => 1.5, 'header' => "User-Agent: OpenFields-Calyper-Analytics/1.0\r\n"],
        ]);
        $resp = @file_get_contents($url, false, $ctx);
        if (is_string($resp)) {
            $raw = $resp;
        }
    }

    if ($raw !== '') {
        $json = json_decode($raw, true);
        if (is_array($json) && !empty($json['success'])) {
            $geo = [
                'country_code' => strtoupper(substr((string) ($json['country_code'] ?? 'XX'), 0, 2)) ?: 'XX',
                'country_name' => substr((string) ($json['country'] ?? 'Desconocido'), 0, 80) ?: 'Desconocido',
                'region'       => substr((string) ($json['region'] ?? ''), 0, 80),
                'city'         => substr((string) ($json['city'] ?? ''), 0, 80),
            ];
            $isp = substr((string) ($json['connection']['isp'] ?? ''), 0, 120);

            if ($conn) {
                $up = $conn->prepare(
                    "INSERT INTO caliper_ip_geo_cache (ip_address, country_code, country_name, region, city, isp, updated_at)
                     VALUES (?, ?, ?, ?, ?, ?, NOW())
                     ON DUPLICATE KEY UPDATE
                       country_code = VALUES(country_code),
                       country_name = VALUES(country_name),
                       region = VALUES(region),
                       city = VALUES(city),
                       isp = VALUES(isp),
                       updated_at = NOW()"
                );
                if ($up) {
                    $up->bind_param('ssssss', $ip, $geo['country_code'], $geo['country_name'], $geo['region'], $geo['city'], $isp);
                    @$up->execute();
                    $up->close();
                }
            }
            return $geo;
        }
    }

    return $default;
}

/**
 * Registra visitas de rastreadores SEO / Bots IA (Googlebot, Bingbot, GPTBot, PerplexityBot)
 * directamente en PHP al renderizar la página, ya que muchos bots no ejecutan JS.
 */
function registrarBotSiAplica(string $pagePath, string $pageLang = 'es'): void
{
    $ua = (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
    if ($ua === '') {
        return;
    }

    $info = detectarBotYDispositivo($ua);
    if ($info['is_bot'] !== 1) {
        return;
    }

    $dbFile = dirname(__DIR__) . '/auth/db.php';
    if (!is_readable($dbFile)) {
        return;
    }

    try {
        require $dbFile;
        if (!isset($conn) || !$conn || (isset($conn->connect_error) && $conn->connect_error)) {
            return;
        }

        asegurarTablasAnalitica($conn);
        $ip          = obtenerIpCliente();
        $visitDate   = date('Y-m-d');
        $visitorHash = substr(hash('sha256', $ip . '|' . $ua), 0, 16);
        $geo         = resolverGeoIp($conn, $ip, false);
        $refUrl      = substr((string) ($_SERVER['HTTP_REFERER'] ?? ''), 0, 500);
        $refHost     = extraerHostReferrer($refUrl);
        $channel     = 'Bot / Rastreador';
        $eventType   = 'bot_crawl';
        $cleanPath   = substr($pagePath, 0, 255);
        $cleanLang   = substr($pageLang, 0, 12);

        $stmt = $conn->prepare(
            "INSERT INTO caliper_traffic_events
             (visit_date, visitor_hash, session_id, ip_address, event_type, page_path, page_lang, browser_lang,
              country_code, country_name, region, city, referrer_host, referrer_url, channel,
              utm_source, utm_medium, utm_campaign, utm_term, device_type, browser, os_name, screen_res,
              is_bot, bot_name, username, meta_json)
             VALUES (?, ?, '', ?, ?, ?, ?, '', ?, ?, ?, ?, ?, ?, ?, '', '', '', '', ?, ?, ?, '', 1, ?, '', NULL)"
        );
        if ($stmt) {
            $stmt->bind_param(
                'sssssssssssssssss',
                $visitDate,
                $visitorHash,
                $ip,
                $eventType,
                $cleanPath,
                $cleanLang,
                $geo['country_code'],
                $geo['country_name'],
                $geo['region'],
                $geo['city'],
                $refHost,
                $refUrl,
                $channel,
                $info['device_type'],
                $info['browser'],
                $info['os_name'],
                $info['bot_name']
            );
            @$stmt->execute();
            $stmt->close();
        }
        $conn->close();
    } catch (Throwable $e) {
        // Nunca interrumpir el render público por un error de analítica
    }
}
