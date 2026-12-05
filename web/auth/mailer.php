<?php
require_once __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

/**
 * Carga las variables de entorno desde web/var_entorno.env si existe.
 */
function cargarEntornoCorreo(): void
{
    static $loaded = false;
    if ($loaded) {
        return;
    }

    $envDir = dirname(__DIR__);
    if (file_exists($envDir . '/var_entorno.env')) {
        $dotenv = Dotenv\Dotenv::createImmutable($envDir, 'var_entorno.env');
        $dotenv->safeLoad();
    }

    $loaded = true;
}

/**
 * Obtiene una variable de entorno de $_ENV / $_SERVER / getenv con valor por defecto.
 */
function envCorreo(string $key, string $default = ''): string
{
    if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
        return trim((string) $_ENV[$key]);
    }
    if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
        return trim((string) $_SERVER[$key]);
    }
    $val = getenv($key);
    if ($val !== false && $val !== '') {
        return trim((string) $val);
    }
    return $default;
}

/**
 * Envía un correo HTML según MAIL_DRIVER en var_entorno.env:
 *   - apps_script : puente HTTPS (puerto 443) propio en Google Apps Script
 *   - smtp        : PHPMailer directo por SMTP (requiere salida 465/587 abierta)
 *
 * @throws Exception Si falta configuración o falla el envío.
 */
function enviarCorreoSMTP(string $toEmail, string $toName, string $subject, string $htmlBody): void
{
    cargarEntornoCorreo();

    $driver = strtolower(envCorreo('MAIL_DRIVER', 'apps_script'));

    if ($driver === 'apps_script' || $driver === 'https') {
        enviarCorreoAppsScript($toEmail, $toName, $subject, $htmlBody);
        return;
    }

    enviarCorreoViaPHPMailer($toEmail, $toName, $subject, $htmlBody);
}

/**
 * Envío por HTTPS (puerto 443) usando un Web App propio de Google Apps Script.
 */
function enviarCorreoAppsScript(string $toEmail, string $toName, string $subject, string $htmlBody): void
{
    $url      = envCorreo('APPS_SCRIPT_URL');
    $token    = envCorreo('APPS_SCRIPT_TOKEN');
    $fromName = envCorreo('SMTP_FROM_NAME', 'Acount AHUSA');
    $replyTo  = envCorreo('SMTP_FROM_EMAIL', 'acount@ahusa.cl');

    if ($url === '' || $token === '') {
        throw new Exception('Falta configurar APPS_SCRIPT_URL o APPS_SCRIPT_TOKEN en var_entorno.env.');
    }

    $payload = json_encode([
        'token'    => $token,
        'to'       => $toEmail,
        'toName'   => $toName,
        'subject'  => $subject,
        'htmlBody' => $htmlBody,
        'fromName' => $fromName,
        'replyTo'  => $replyTo,
    ], JSON_UNESCAPED_UNICODE);

    if ($payload === false) {
        throw new Exception('Error al codificar el correo en JSON.');
    }

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json; charset=utf-8'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS      => 5,
        CURLOPT_TIMEOUT        => 20,
        CURLOPT_SSL_VERIFYPEER => true,
    ]);

    $body     = curl_exec($ch);
    $curlErr  = curl_error($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($body === false) {
        throw new Exception('Error de conexión HTTPS con Apps Script: ' . $curlErr);
    }

    $data = json_decode($body, true);
    if ($httpCode < 200 || $httpCode >= 300 || !is_array($data) || empty($data['ok'])) {
        $detalle = is_array($data) && isset($data['error'])
            ? $data['error']
            : ('HTTP ' . $httpCode . ' - ' . substr(strip_tags($body), 0, 200));
        throw new Exception('No se pudo enviar el correo por Apps Script: ' . $detalle);
    }
}

/**
 * Envío directo por SMTP usando PHPMailer.
 */
function enviarCorreoViaPHPMailer(string $toEmail, string $toName, string $subject, string $htmlBody): void
{
    $host       = envCorreo('SMTP_HOST');
    $port       = (int) envCorreo('SMTP_PORT', '587');
    $encryption = strtolower(envCorreo('SMTP_ENCRYPTION', $port === 465 ? 'ssl' : 'tls'));
    $authRaw    = strtolower(envCorreo('SMTP_AUTH', 'true'));
    $useAuth    = !in_array($authRaw, ['false', '0', 'no', 'off'], true);
    $user       = envCorreo('SMTP_USER');
    $pass       = envCorreo('SMTP_PASS');
    $fromEmail  = envCorreo('SMTP_FROM_EMAIL', $user !== '' ? $user : 'acount@ahusa.cl');
    $fromName   = envCorreo('SMTP_FROM_NAME', 'Acount AHUSA');

    if ($host === '') {
        throw new Exception('Falta configurar SMTP_HOST en var_entorno.env.');
    }
    if ($useAuth && ($user === '' || $pass === '')) {
        throw new Exception('Falta configurar SMTP_USER o SMTP_PASS en var_entorno.env.');
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host     = $host;
        $mail->Port     = $port;
        $mail->SMTPAuth = $useAuth;
        $mail->Timeout  = 15;
        $mail->CharSet  = 'UTF-8';

        if ($useAuth) {
            $mail->Username = $user;
            $mail->Password = $pass;
        }

        if ($encryption === 'ssl' || $encryption === 'smtps') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        } elseif ($encryption === 'tls' || $encryption === 'starttls') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        } else {
            $mail->SMTPSecure  = '';
            $mail->SMTPAutoTLS = false;
        }

        $mail->setFrom($fromEmail, $fromName);
        $mail->addAddress($toEmail, $toName);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $htmlBody;
        $mail->AltBody = trim(preg_replace('/\s+/', ' ', strip_tags($htmlBody)));

        $mail->send();
    } catch (PHPMailerException $e) {
        $detalle = $mail->ErrorInfo !== '' ? $mail->ErrorInfo : $e->getMessage();
        throw new Exception('No se pudo enviar el correo SMTP: ' . $detalle);
    }
}

/**
 * Genera una plantilla HTML minimalista, profesional y 100% compatible con Gmail,
 * Outlook y Apple Mail (CSS inline + tablas + preheader + enlace de respaldo).
 *
 * Opciones soportadas en $opts:
 *   - preheader  (string)   Texto de vista previa en bandeja de entrada
 *   - badge      (string)   Etiqueta superior corta (ej: "CONFIRMACIÓN DE CUENTA")
 *   - titulo     (string)   Titular principal
 *   - saludo     (string)   Ej: "Hola, Juan"
 *   - parrafos   (string[]) Párrafos del mensaje (texto plano, se escapan automáticamente)
 *   - highlights (array[])  Lista opcional [['titulo' => ..., 'detalle' => ...], ...]
 *   - ctaTexto   (string)   Texto del botón principal
 *   - ctaUrl     (string)   URL del botón principal
 *   - notaTitulo (string)   Título de recuadro informativo opcional
 *   - notaTexto  (string)   Texto de recuadro informativo opcional
 */
function renderPlantillaCorreoAHUSA(array $opts): string
{
    $e = static fn(string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');

    $preheader  = $e((string) ($opts['preheader'] ?? 'Notificación de Sistema Caliper — AHUSA'));
    $badge      = $e((string) ($opts['badge'] ?? 'SISTEMA CALIPER'));
    $titulo     = $e((string) ($opts['titulo'] ?? ''));
    $saludo     = $e((string) ($opts['saludo'] ?? ''));
    $parrafos   = is_array($opts['parrafos'] ?? null) ? $opts['parrafos'] : [];
    $highlights = is_array($opts['highlights'] ?? null) ? $opts['highlights'] : [];
    $ctaTexto   = $e((string) ($opts['ctaTexto'] ?? ''));
    $ctaUrlRaw  = (string) ($opts['ctaUrl'] ?? '');
    $ctaUrl     = $e($ctaUrlRaw);
    $notaTitulo = $e((string) ($opts['notaTitulo'] ?? ''));
    $notaTexto  = $e((string) ($opts['notaTexto'] ?? ''));
    $anio       = date('Y');

    $htmlParrafos = '';
    foreach ($parrafos as $p) {
        $htmlParrafos .= '<p style="margin:0 0 16px 0;font-size:15px;line-height:1.68;color:#3B4A3E;">'
            . $e((string) $p)
            . '</p>';
    }

    $htmlHighlights = '';
    if (!empty($highlights)) {
        $filas = '';
        $totalH = count($highlights);
        foreach (array_values($highlights) as $idx => $item) {
            $hTit = $e((string) ($item['titulo'] ?? ''));
            $hDet = $e((string) ($item['detalle'] ?? ''));
            $borde = ($idx < $totalH - 1) ? 'border-bottom:1px solid #EBF0EB;' : '';
            $filas .= '<tr>'
                . '<td style="padding:11px 0;' . $borde . '">'
                . '<span style="display:inline-block;width:8px;height:8px;border-radius:50%;background-color:#2D6A36;margin-right:10px;vertical-align:middle;"></span>'
                . '<strong style="font-size:14px;color:#142818;vertical-align:middle;">' . $hTit . '</strong>'
                . '<div style="margin:4px 0 0 18px;font-size:13px;line-height:1.5;color:#5A6B5D;">' . $hDet . '</div>'
                . '</td>'
                . '</tr>';
        }
        $htmlHighlights = '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:20px 0 24px 0;background-color:#F7FAF7;border:1px solid #E4ECE4;border-radius:10px;">'
            . '<tr><td style="padding:8px 20px;">'
            . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0">' . $filas . '</table>'
            . '</td></tr>'
            . '</table>';
    }

    $htmlCta = '';
    if ($ctaTexto !== '' && $ctaUrl !== '') {
        $htmlCta = '<table role="presentation" cellpadding="0" cellspacing="0" style="margin:28px 0 24px 0;">'
            . '<tr>'
            . '<td align="center" bgcolor="#193815" style="border-radius:8px;">'
            . '<a href="' . $ctaUrl . '" target="_blank" style="display:inline-block;padding:14px 30px;font-size:15px;font-weight:600;color:#FFFFFF;text-decoration:none;letter-spacing:0.01em;border-radius:8px;background-color:#193815;">'
            . $ctaTexto
            . '</a>'
            . '</td>'
            . '</tr>'
            . '</table>';
    }

    $htmlNota = '';
    if ($notaTexto !== '') {
        $tituloBloque = $notaTitulo !== ''
            ? '<div style="font-size:13px;font-weight:600;color:#193815;margin-bottom:4px;">' . $notaTitulo . '</div>'
            : '';
        $htmlNota = '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:0 0 22px 0;background-color:#F6F8F6;border-left:3px solid #2D6A36;border-radius:0 8px 8px 0;">'
            . '<tr><td style="padding:14px 16px;">'
            . $tituloBloque
            . '<div style="font-size:13px;line-height:1.55;color:#4E5E51;">' . $notaTexto . '</div>'
            . '</td></tr>'
            . '</table>';
    }

    $htmlFallback = '';
    if ($ctaUrl !== '') {
        $htmlFallback = '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top:8px;border-top:1px solid #EEF2EE;">'
            . '<tr><td style="padding-top:18px;">'
            . '<p style="margin:0 0 6px 0;font-size:12px;color:#748577;">Si el botón no funciona, copia y pega este enlace en tu navegador:</p>'
            . '<p style="margin:0;font-size:12px;line-height:1.5;word-break:break-all;">'
            . '<a href="' . $ctaUrl . '" style="color:#2D6A36;text-decoration:underline;">' . $ctaUrl . '</a>'
            . '</p>'
            . '</td></tr>'
            . '</table>';
    }

    return '<!DOCTYPE html>'
        . '<html lang="es">'
        . '<head>'
        . '<meta charset="UTF-8">'
        . '<meta name="viewport" content="width=device-width,initial-scale=1.0">'
        . '<meta name="color-scheme" content="light">'
        . '<title>' . $titulo . '</title>'
        . '</head>'
        . '<body style="margin:0;padding:0;background-color:#F2F5F2;font-family:-apple-system,BlinkMacSystemFont,\'Segoe UI\',Roboto,Helvetica,Arial,sans-serif;-webkit-font-smoothing:antialiased;">'
        // Preheader oculto para vista previa elegante en Gmail / iOS / Outlook
        . '<div style="display:none;font-size:1px;color:#F2F5F2;line-height:1px;max-height:0;max-width:0;opacity:0;overflow:hidden;">'
        . $preheader . '&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;'
        . '</div>'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#F2F5F2;padding:36px 16px;">'
        . '<tr><td align="center">'
        // Tarjeta principal
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:580px;background-color:#FFFFFF;border:1px solid #E2E9E2;border-radius:14px;overflow:hidden;">'
        // Acento superior verde bosque
        . '<tr><td style="height:5px;background-color:#193815;font-size:0;line-height:0;">&nbsp;</td></tr>'
        // Encabezado limpio con logo y badge
        . '<tr><td style="padding:32px 36px 20px 36px;border-bottom:1px solid #F0F4F0;">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0">'
        . '<tr>'
        . '<td align="left" valign="middle">'
        . '<img src="https://ahusa.cl/imagenes/logo-transparente_2.png" alt="AHUSA" width="118" style="display:block;border:0;outline:none;height:auto;">'
        . '</td>'
        . '<td align="right" valign="middle">'
        . '<span style="display:inline-block;padding:5px 11px;font-size:11px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:#1F4D26;background-color:#EDF4EE;border-radius:999px;">'
        . $badge
        . '</span>'
        . '</td>'
        . '</tr>'
        . '</table>'
        . '</td></tr>'
        // Cuerpo editorial
        . '<tr><td style="padding:32px 36px 28px 36px;">'
        . '<h1 style="margin:0 0 18px 0;font-size:23px;font-weight:700;line-height:1.3;letter-spacing:-0.02em;color:#111F14;">' . $titulo . '</h1>'
        . ($saludo !== '' ? '<p style="margin:0 0 14px 0;font-size:15px;font-weight:600;color:#1F3323;">' . $saludo . '</p>' : '')
        . $htmlParrafos
        . $htmlHighlights
        . $htmlCta
        . $htmlNota
        . $htmlFallback
        . '</td></tr>'
        // Footer minimalista
        . '<tr><td style="padding:22px 36px;background-color:#F8FAF8;border-top:1px solid #ECF1EC;">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0">'
        . '<tr>'
        . '<td style="font-size:12px;line-height:1.6;color:#6E7F71;">'
        . '<strong style="color:#2B402F;">Sistema Caliper · AHUSA / OpenFields</strong><br>'
        . '<a href="https://ahusa.cl" style="color:#2D6A36;text-decoration:none;">ahusa.cl</a>'
        . ' &nbsp;·&nbsp; '
        . '<a href="mailto:contacto@ahusa.cl" style="color:#6E7F71;text-decoration:none;">contacto@ahusa.cl</a><br>'
        . '&copy; ' . $anio . ' AHUSA. Todos los derechos reservados.'
        . '</td>'
        . '</tr>'
        . '</table>'
        . '</td></tr>'
        . '</table>'
        . '</td></tr>'
        . '</table>'
        . '</body>'
        . '</html>';
}

