<?php
require_once __DIR__ . '/security.php';
iniciarSesionSegura();
require 'db.php'; // Archivo con la conexión a la base de datos
require_once __DIR__ . '/mailer.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];
$inTransaction = false;

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verificarHoneypot();
        verificarRateLimit('reset_password', 5, 900);
        validarCaptcha($_POST['captcha'] ?? '');

        $email = trim($_POST['email'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('El correo electrónico ingresado no es válido.');
        }

        // Mensaje genérico para evitar enumeración de correos registrados
        $mensajeGenerico = 'Si el correo está registrado, hemos enviado un enlace de restablecimiento (revisa también tu carpeta de spam).';

        // Verificar si el correo electrónico existe
        $stmt = $conn->prepare("SELECT id, username FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($user_id, $username);
            $stmt->fetch();
            $stmt->close();

            // Generar un token de restablecimiento
            $token = bin2hex(random_bytes(50));

            $conn->begin_transaction();
            $inTransaction = true;

            // Invalidar tokens previos del mismo usuario y guardar el nuevo (1 hora)
            $delStmt = $conn->prepare("DELETE FROM password_resets WHERE user_id = ?");
            if ($delStmt) {
                $delStmt->bind_param("i", $user_id);
                $delStmt->execute();
                $delStmt->close();
            }

            $insertStmt = $conn->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))");
            if (!$insertStmt) {
                throw new Exception('Error interno al procesar la solicitud.');
            }
            $insertStmt->bind_param("is", $user_id, $token);
            if (!$insertStmt->execute()) {
                throw new Exception('Error interno al generar el token de restablecimiento.');
            }
            $insertStmt->close();

            // Preparar el contenido del correo electrónico
            $reset_link   = "https://ahusa.cl/auth/reset_password.php?token=" . urlencode($token);
            $emailContent = renderPlantillaCorreoAHUSA([
                'preheader'  => 'Usa este enlace seguro para crear una nueva contraseña en Sistema Caliper (expira en 1 hora).',
                'badge'      => 'Seguridad',
                'titulo'     => 'Restablece tu contraseña',
                'saludo'     => 'Hola, ' . $username . ':',
                'parrafos'   => [
                    'Recibimos una solicitud para restablecer la contraseña de tu cuenta en Sistema Caliper.',
                    'Presiona el siguiente botón para definir una nueva contraseña de forma segura:',
                ],
                'ctaTexto'   => 'Crear nueva contraseña',
                'ctaUrl'     => $reset_link,
                'notaTitulo' => 'Enlace de uso único · Expira en 1 hora',
                'notaTexto'  => 'Por tu seguridad, este enlace dejará de funcionar automáticamente en 60 minutos o apenas completes el cambio. Si no realizaste esta solicitud, ignora este correo y tu contraseña actual seguirá intacta.',
            ]);

            // Enviar el correo electrónico vía mailer central
            enviarCorreoSMTP($email, $username, 'Restablece tu contraseña — Sistema Caliper', $emailContent);

            $conn->commit();
            $inTransaction = false;
        } else {
            $stmt->close();
        }

        $response['message'] = $mensajeGenerico;
        $response['success'] = true;
    } else {
        throw new Exception('Método de solicitud no válido.');
    }
} catch (Exception $e) {
    if ($inTransaction) {
        $conn->rollback();
    }
    $response['message'] = $e->getMessage();
}

$conn->close();
echo json_encode($response);
?>
