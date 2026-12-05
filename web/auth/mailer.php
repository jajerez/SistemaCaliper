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
