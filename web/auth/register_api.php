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

        $confirmLink  = 'https://ahusa.cl/auth/confirm.php?token=' . urlencode($token);

        $emailContent = renderPlantillaCorreoAHUSA([
            'preheader'  => 'Activa tu cuenta en Sistema Caliper para comenzar a procesar tus inventarios forestales.',
            'badge'      => 'Bienvenida',
            'titulo'     => 'Confirma tu cuenta en Sistema Caliper',
            'saludo'     => 'Hola, ' . $username . ':',
            'parrafos'   => [
                'Te damos la bienvenida a Sistema Caliper de AHUSA / OpenFields. Tu registro fue recibido correctamente y solo falta un paso para activar tu acceso.',
                'Haz clic en el siguiente botón para confirmar tu dirección de correo electrónico y habilitar tu cuenta:',
            ],
            'highlights' => [
                [
                    'titulo'  => 'Validación automatizada de inventarios',
                    'detalle' => 'Detecta inconsistencias de terreno antes de generar tus reportes finales.',
                ],
                [
                    'titulo'  => 'Resultados en Excel y gráficos listos para análisis',
                    'detalle' => 'Descarga tus informes directamente desde la pestaña de resultados con tu usuario.',
                ],
                [
                    'titulo'  => 'Historial centralizado',
                    'detalle' => 'Consulta tus procesos anteriores cuando lo necesites desde ahusa.cl.',
                ],
            ],
            'ctaTexto'   => 'Confirmar correo electrónico',
            'ctaUrl'     => $confirmLink,
            'notaTitulo' => '¿No creaste esta cuenta?',
            'notaTexto'  => 'Si no solicitaste este registro, puedes ignorar este mensaje con total tranquilidad: la cuenta permanecerá inactiva.',
        ]);

        if (!$stmt->execute()) {
            throw new Exception('Error al registrar el usuario: ' . $stmt->error);
        }
        $stmt->close();

        // Enviar correo de confirmación vía mailer central
        enviarCorreoSMTP($email, $username, 'Confirma tu cuenta en Sistema Caliper — AHUSA', $emailContent);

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
