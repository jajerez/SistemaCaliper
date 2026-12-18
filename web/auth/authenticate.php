<?php
require_once __DIR__ . '/security.php';
iniciarSesionSegura();
require 'db.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método de solicitud no válido.');
    }

    verificarHoneypot();
    verificarRateLimit('login', 10, 900);
    validarCaptcha($_POST['captcha'] ?? '');

    $username = trim($_POST['username'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        throw new Exception('Usuario o contraseña incorrecta.');
    }

    $stmt = $conn->prepare("SELECT id, username, email, password FROM usuarios WHERE (username = ? OR email = ?) AND is_active = 1 LIMIT 1");
    if ($stmt === false) {
        throw new Exception('Error interno al procesar el inicio de sesión.');
    }
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']  = (int) $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email']    = strtolower(trim((string) ($user['email'] ?? '')));
            $response['success']  = true;
            $response['message']  = 'Inicio de sesión exitoso.';
        } else {
            $response['message'] = 'Usuario o Contraseña incorrecta.';
        }
    } else {
        $response['message'] = 'Usuario o Contraseña incorrecta.';
    }
    $stmt->close();
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

$conn->close();
echo json_encode($response);
?>
