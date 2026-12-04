<?php
session_start();
require 'db.php'; // Archivo con la conexión a la base de datos

header('Content-Type: application/json');
$response = ['success' => false, 'message' => ''];

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['token'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        // Verificar que las contraseñas coinciden
        if ($new_password !== $confirm_password) {
            throw new Exception("Las contraseñas no coinciden.");
        }

        // Buscar el token en la base de datos
        $stmt = $conn->prepare("SELECT user_id FROM password_resets WHERE token = ? AND expires_at > NOW()");
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($user_id);
            $stmt->fetch();

            // Encriptar la nueva contraseña
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            // Actualizar la contraseña en la base de datos
            $update_stmt = $conn->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
            $update_stmt->bind_param("si", $hashed_password, $user_id);

            if ($update_stmt->execute()) {
                // Iniciar sesión automáticamente
                $_SESSION['user_id'] = $user_id;

                // Eliminar el token usado
                $delete_stmt = $conn->prepare("DELETE FROM password_resets WHERE user_id = ?");
                $delete_stmt->bind_param("i", $user_id);
                $delete_stmt->execute();

                $response['message'] = "Contraseña restablecida con éxito.";
                $response['success'] = true;
            } else {
                throw new Exception("Error al restablecer la contraseña.");
            }

            $update_stmt->close();
        } else {
            throw new Exception("Token inválido o expirado.");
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
