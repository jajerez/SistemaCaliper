<?php
/**
 * Helper SEO centralizado para SistemaCaliper (ahusa.cl / OpenFields SpA).
 * Lee opcionalmente GA4_MEASUREMENT_ID y GSC_VERIFICATION_CODE desde var_entorno.env
 * sin fallar si el archivo no existe en entorno de pruebas.
 */

function caliperSeoLoadEnv(): array
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }

    $cached = [
        'GA4_MEASUREMENT_ID'    => '',
        'GSC_VERIFICATION_CODE' => '',
    ];

    $envPath = dirname(__DIR__) . '/var_entorno.env';
    if (!is_readable($envPath)) {
        return $cached;
    }

    $lines = @file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (!is_array($lines)) {
        return $cached;
    }

    foreach ($lines as $line) {
        $trim = trim($line);
        if ($trim === '' || str_starts_with($trim, '#') || !str_contains($trim, '=')) {
            continue;
        }
        [$k, $v] = explode('=', $trim, 2);
        $k = trim($k);
        $v = trim($v, " \t\n\r\0\x0B\"'");
        if (array_key_exists($k, $cached)) {
            $cached[$k] = $v;
        }
    }

    return $cached;
}

function caliperRenderAnalyticsHeadTags(): string
{
    $env = caliperSeoLoadEnv();
    $out = '';

    if ($env['GSC_VERIFICATION_CODE'] !== '') {
        $code = htmlspecialchars($env['GSC_VERIFICATION_CODE'], ENT_QUOTES, 'UTF-8');
        $out .= "    <meta name=\"google-site-verification\" content=\"{$code}\">\n";
    }

    if ($env['GA4_MEASUREMENT_ID'] !== '' && preg_match('/^G-[A-Z0-9]+$/i', $env['GA4_MEASUREMENT_ID'])) {
        $gaId = htmlspecialchars($env['GA4_MEASUREMENT_ID'], ENT_QUOTES, 'UTF-8');
        $out .= "    <!-- Google Analytics 4 -->\n";
        $out .= "    <script async src=\"https://www.googletagmanager.com/gtag/js?id={$gaId}\"></script>\n";
        $out .= "    <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','{$gaId}');</script>\n";
    }

    return $out;
}
