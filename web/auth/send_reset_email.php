<?php
session_start();
require 'db.php'; // Archivo con la conexión a la base de datos
require_once __DIR__ . '/mailer.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];
$inTransaction = false;

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = trim($_POST['email'] ?? '');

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

            // Guardar el token en la base de datos con expiración de 1 hora
            $insertStmt = $conn->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))");
            if (!$insertStmt) {
                throw new Exception("Error preparando consulta: " . $conn->error);
            }
            $insertStmt->bind_param("is", $user_id, $token);
            if (!$insertStmt->execute()) {
                throw new Exception("Error al guardar token: " . $insertStmt->error);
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

            // Enviar el correo electrónico vía SMTP (PHPMailer)
            enviarCorreoSMTP($email, $username, 'Restablecimiento de Contraseña', $emailContent);

            $conn->commit();
            $inTransaction = false;

            $response['message'] = 'Hemos enviado un enlace de restablecimiento a su correo electrónico.';
            $response['success'] = true;
        } else {
            $stmt->close();
            $response['message'] = 'El correo electrónico no existe en nuestra base de datos.';
        }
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
