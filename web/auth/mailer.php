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
 * Envía un correo HTML usando PHPMailer por SMTP (sin depender de APIs externas).
 *
 * Variables requeridas en var_entorno.env:
 *   SMTP_HOST, SMTP_PORT (587|465|25), SMTP_ENCRYPTION (tls|ssl|none),
 *   SMTP_AUTH (true|false), SMTP_USER, SMTP_PASS,
 *   SMTP_FROM_EMAIL, SMTP_FROM_NAME
 *
 * @throws Exception Si falta configuración SMTP o falla el envío.
 */
function enviarCorreoSMTP(string $toEmail, string $toName, string $subject, string $htmlBody): void
{
    cargarEntornoCorreo();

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
        throw new Exception('No se pudo enviar el correo SMTP: ' . $mail->ErrorInfo);
    }
}
