<?php
session_start();
require 'db.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE username = ? AND is_active = 1");
    if ($stmt === false) {
        $response['message'] = "Error en la preparación de la consulta: " . $conn->error;
        echo json_encode($response);
        exit();
    }
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result === false) {
        $response['message'] = "Error en la ejecución de la consulta: " . $stmt->error;
        echo json_encode($response);
        exit();
    }

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $username;
            $response['success'] = true;
            $response['message'] = "Inicio de sesión exitoso.";
        } else {
            $response['message'] = "Usuario o Contraseña incorrecta.";
        }
    } else {
        $response['message'] = "Usuario o Contraseña incorrecta.";
    }
    $stmt->close();
} else {
    $response['message'] = "Método de solicitud no válido.";
}

$conn->close();
echo json_encode($response);
?>
