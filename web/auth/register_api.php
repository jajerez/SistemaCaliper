<?php
session_start();
require 'db.php'; // Archivo con la conexión a la base de datos
require '../vendor/autoload.php'; // Asegúrate de haber instalado SendGrid via Composer

use SendGrid\Mail\Mail;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__, '../var_entorno.env');
$dotenv->load();


header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

try {
    if ($db_error !== null) {
        throw new Exception($db_error);
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $token = bin2hex(random_bytes(50));

        // Verificar si el usuario o correo ya existe
        $checkStmt = $conn->prepare("SELECT id FROM usuarios WHERE username = ? OR email = ?");
        if (!$checkStmt) {
            throw new Exception("Error preparing statement: " . $conn->error);
        }
        $checkStmt->bind_param("ss", $username, $email);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            $response['message'] = 'El nombre de usuario o correo electrónico ya está en uso.';
            echo json_encode($response);
            exit;
        }
        $checkStmt->close();

        // Temporalmente se registra con is_active = 1 mientras SendGrid está comentado:
        // $stmt = $conn->prepare("INSERT INTO usuarios (username, email, password, token, is_active) VALUES (?, ?, ?, ?, 0)");
        $stmt = $conn->prepare("INSERT INTO usuarios (username, email, password, token, is_active) VALUES (?, ?, ?, ?, 1)");
        if (!$stmt) {
            throw new Exception("Error preparing statement: " . $conn->error);
        }

        $stmt->bind_param("ssss", $username, $email, $password, $token);

        //$emailContent = $_ENV['EMAIL_TEMPLATE_HTML'];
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
                .confirm-btn {
                    display: inline-block;
                    padding: 10px 20px;
                    margin: 20px 0;
                    font-size: 16px;
                    color: #fff;
                    background-color: #508bfc;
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
                    <h1>Bienvenido al sistema AHUSA Caliper</h1>
                    <p>Estimado {{username}},</p>
                    <p>Nos complace darte la bienvenida al sistema AHUSA Caliper, una herramienta diseñada para ayudarte a optimizar al máximo tu bosque.</p>
                    <p>Por favor, confirma tu correo electrónico para empezar a utilizar nuestra plataforma:</p>
                    <p><a href="http://ahusa.cl/auth/confirm.php?token={{token}}" class="confirm-btn">Confirmar correo electrónico</a></p>
                    <p>Si tienes alguna pregunta, no dudes en contactarnos.</p>
                    <p>¡Gracias por unirte a nosotros!</p>
                    <p>Saludos,<br>El equipo de AHUSA</p>
                </div>
                <div class="email-footer">
                    <p>© 2024 AHUSA. Todos los derechos reservados.</p>
                </div>
            </div>
        </body>
        </html>';
        $emailContent = str_replace('{{username}}', $username, $emailContent);
        $emailContent = str_replace('{{token}}', $token, $emailContent);

        if ($stmt->execute()) {
            /* === BLOQUE SENDGRID COMENTADO TEMPORALMENTE ===
            $emailObj = new Mail();
            $emailObj->setFrom("acount@ahusa.cl", "Acount AHUSA");
            $emailObj->setSubject("Confirma tu correo electrónico");
            $emailObj->addTo($email, $username);
            $emailObj->addContent(
                "text/html", 
                $emailContent
                
            );
            $apiKey = $_ENV['API_KEY_SENDGRID'];
            $sendgrid = new \SendGrid($apiKey);
            try {
                $responseSendgrid = $sendgrid->send($emailObj);
                if ($responseSendgrid->statusCode() == 202) {
                    $response['message'] = 'Registro exitoso. Por favor, revisa tu correo electrónico para confirmar tu cuenta.';
                    $response['success'] = true;
                } else {
                    throw new Exception("Error al enviar el correo: " . $responseSendgrid->body());
                }
            } catch (Exception $e) {
                throw new Exception("El mensaje no pudo ser enviado. Error de SendGrid: {$e->getMessage()}");
            }
            === FIN BLOQUE SENDGRID COMENTADO === */

            $response['message'] = 'Registro exitoso. Tu cuenta ya está activa y puedes iniciar sesión.';
            $response['success'] = true;
        } else {
            throw new Exception('Error al registrar el usuario: ' . $stmt->error);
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
