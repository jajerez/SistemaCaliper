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
            $safeUsername = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
            $reset_link   = "https://ahusa.cl/auth/reset_password.php?token=" . urlencode($token);
            $emailContent = '
            <html>
            <head>
                <style>
                    .email-body {
                        font-family: Arial, sans-serif;
                        color: #333;
                    }
                    .email-header {
                        text-align: center;
                        margin-bottom: 20px;
                    }
                    .email-content {
                        margin: 20px;
                    }
                    .email-footer {
                        text-align: center;
                        margin-top: 20px;
                        font-size: 12px;
                        color: #888;
                    }
                    .reset-btn {
                        display: inline-block;
                        padding: 10px 20px;
                        margin: 20px 0;
                        font-size: 16px;
                        color: #fff;
                        background-color: #193815;
                        border-radius: 5px;
                        text-decoration: none;
                    }
                </style>
            </head>
            <body>
                <div class="email-body">
                    <div class="email-header">
                        <img src="https://ahusa.cl/imagenes/logo-transparente_2.png" alt="AHUSA Logo" width="150">
                    </div>
                    <div class="email-content">
                        <h1>Restablecimiento de Contraseña</h1>
                        <p>Estimado ' . $safeUsername . ',</p>
                        <p>Has solicitado restablecer tu contraseña. Haz clic en el enlace a continuación para crear una nueva contraseña:</p>
                        <p><a href="' . $reset_link . '" class="reset-btn">Restablecer Contraseña</a></p>
                        <p>Este enlace expirará en 1 hora.</p>
                        <p>Si no solicitaste este cambio, puedes ignorar este correo.</p>
                    </div>
                    <div class="email-footer">
                        <p>© ' . date('Y') . ' AHUSA. Todos los derechos reservados.</p>
                    </div>
                </div>
            </body>
            </html>';

            // Enviar el correo electrónico vía mailer central
            enviarCorreoSMTP($email, $username, 'Restablecimiento de Contraseña', $emailContent);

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
