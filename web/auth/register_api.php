<?php
require_once __DIR__ . '/security.php';
iniciarSesionSegura();
require 'db.php'; // Archivo con la conexión a la base de datos
require_once __DIR__ . '/mailer.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];
$inTransaction = false;

try {
    if ($db_error !== null) {
        throw new Exception('Error temporal de conexión con la base de datos.');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verificarHoneypot();
        verificarRateLimit('register', 5, 900);
        validarCaptcha($_POST['captcha'] ?? '');

        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $rawPassword = (string) ($_POST['password'] ?? '');

        if (!preg_match('/^[a-zA-Z0-9._-]{3,50}$/', $username)) {
            throw new Exception('El nombre de usuario debe tener entre 3 y 50 caracteres (solo letras, números, punto, guión o guión bajo).');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('El correo electrónico ingresado no es válido.');
        }
        if (strlen($rawPassword) < 8) {
            throw new Exception('La contraseña debe tener al menos 8 caracteres.');
        }

        $password = password_hash($rawPassword, PASSWORD_BCRYPT);
        $token = bin2hex(random_bytes(50));

        // Verificar si el usuario o correo ya existe
        $checkStmt = $conn->prepare("SELECT id FROM usuarios WHERE username = ? OR email = ?");
        if (!$checkStmt) {
            throw new Exception('Error interno al validar disponibilidad de usuario.');
        }
        $checkStmt->bind_param("ss", $username, $email);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            $checkStmt->close();
            $response['message'] = 'El nombre de usuario o correo electrónico ya está en uso.';
            echo json_encode($response);
            exit;
        }
        $checkStmt->close();

        // Iniciar transacción: si falla el envío de correo, no queda el usuario huérfano sin confirmar
        $conn->begin_transaction();
        $inTransaction = true;

        $stmt = $conn->prepare("INSERT INTO usuarios (username, email, password, token, is_active) VALUES (?, ?, ?, ?, 0)");
        if (!$stmt) {
            throw new Exception('Error interno al registrar el usuario.');
        }

        $stmt->bind_param("ssss", $username, $email, $password, $token);

        $safeUsername = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
        $confirmLink  = 'https://ahusa.cl/auth/confirm.php?token=' . urlencode($token);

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
                    <p>Estimado ' . $safeUsername . ',</p>
                    <p>Nos complace darte la bienvenida al sistema AHUSA Caliper, una herramienta diseñada para ayudarte a optimizar al máximo tu bosque.</p>
                    <p>Por favor, confirma tu correo electrónico para empezar a utilizar nuestra plataforma:</p>
                    <p><a href="' . $confirmLink . '" class="confirm-btn">Confirmar correo electrónico</a></p>
                    <p>Si tienes alguna pregunta, no dudes en contactarnos.</p>
                    <p>¡Gracias por unirte a nosotros!</p>
                    <p>Saludos,<br>El equipo de AHUSA</p>
                </div>
                <div class="email-footer">
                    <p>© ' . date('Y') . ' AHUSA. Todos los derechos reservados.</p>
                </div>
            </div>
        </body>
        </html>';

        if (!$stmt->execute()) {
            throw new Exception('Error al registrar el usuario: ' . $stmt->error);
        }
        $stmt->close();

        // Enviar correo de confirmación vía SMTP (PHPMailer)
        enviarCorreoSMTP($email, $username, 'Confirma tu correo electrónico', $emailContent);

        $conn->commit();
        $inTransaction = false;

        $response['message'] = 'Registro exitoso. Por favor, revisa tu correo electrónico para confirmar tu cuenta.';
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
