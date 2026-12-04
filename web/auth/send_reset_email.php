<?php
session_start();
require 'db.php'; // Archivo con la conexión a la base de datos
require '../vendor/autoload.php'; // Asegúrate de haber instalado SendGrid via Composer

use SendGrid\Mail\Mail;

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__, '../var_entorno.env');
$dotenv->load();

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST['email'];

        // Verificar si el correo electrónico existe
        $stmt = $conn->prepare("SELECT id, username FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($user_id, $username);
            $stmt->fetch();

            // Generar un token de restablecimiento
            $token = bin2hex(random_bytes(50));

            // Guardar el token en la base de datos con una fecha de expiración
            $expires_at = date('Y-m-d H:i:s', time() + 3600); // Agrega 1 hora (3600 segundos) al tiempo actual
            $stmt = $conn->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))");
            $stmt->bind_param("is", $user_id, $token);
            $stmt->execute();

            // Preparar el contenido del correo electrónico
            $reset_link = "https://ahusa.cl/auth/reset_password.php?token=" . $token;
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
                        <p>Estimado ' . $username . ',</p>
                        <p>Has solicitado restablecer tu contraseña. Haz clic en el enlace a continuación para crear una nueva contraseña:</p>
                        <p><a href="' . $reset_link . '" class="reset-btn">Restablecer Contraseña</a></p>
                        <p>Este enlace expirará en 1 hora.</p>
                        <p>Si no solicitaste este cambio, puedes ignorar este correo.</p>
                    </div>
                    <div class="email-footer">
                        <p>© 2024 AHUSA. Todos los derechos reservados.</p>
                    </div>
                </div>
            </body>
            </html>';

            // Enviar el correo electrónico usando SendGrid
            $emailObj = new Mail();
            $emailObj->setFrom("acount@ahusa.cl", "Acount AHUSA");
            $emailObj->setSubject("Restablecimiento de Contraseña");
            $emailObj->addTo($email, $username);
            $emailObj->addContent("text/html", $emailContent);

            $apiKey = $_ENV['API_KEY_SENDGRID'];
            $sendgrid = new \SendGrid($apiKey);

            try {
                $responseSendgrid = $sendgrid->send($emailObj);
                if ($responseSendgrid->statusCode() == 202) {
                    $response['message'] = 'Hemos enviado un enlace de restablecimiento a su correo electrónico.';
                    $response['success'] = true;
                } else {
                    throw new Exception("Error al enviar el correo: " . $responseSendgrid->body());
                }
            } catch (Exception $e) {
                throw new Exception("El mensaje no pudo ser enviado. Error de SendGrid: {$e->getMessage()}");
            }
        } else {
            $response['message'] = 'El correo electrónico no existe en nuestra base de datos.';
        }
        $stmt->close();
    } else {
        throw new Exception('Método de solicitud no válido.');
    }
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

$conn->close();
echo json_encode($response);
?>
