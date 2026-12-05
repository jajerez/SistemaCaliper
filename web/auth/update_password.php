<?php
require_once __DIR__ . '/security.php';
iniciarSesionSegura();
require 'db.php'; // Archivo con la conexión a la base de datos

header('Content-Type: application/json');
$response = ['success' => false, 'message' => ''];

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verificarRateLimit('update_password', 10, 900);

        $token = trim($_POST['token'] ?? '');
        $new_password = (string) ($_POST['new_password'] ?? '');
        $confirm_password = (string) ($_POST['confirm_password'] ?? '');

        if ($token === '') {
            throw new Exception('Token inválido o expirado.');
        }

        if (strlen($new_password) < 8) {
            throw new Exception('La contraseña debe tener al menos 8 caracteres.');
        }

        // Verificar que las contraseñas coinciden
        if ($new_password !== $confirm_password) {
            throw new Exception('Las contraseñas no coinciden.');
        }

        // Buscar el token en la base de datos junto con el username
        $stmt = $conn->prepare(
            "SELECT pr.user_id, u.username
             FROM password_resets pr
             INNER JOIN usuarios u ON u.id = pr.user_id
             WHERE pr.token = ? AND pr.expires_at > NOW()"
        );
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($user_id, $username);
            $stmt->fetch();

            // Encriptar la nueva contraseña
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            // Actualizar la contraseña en la base de datos
            $update_stmt = $conn->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
            $update_stmt->bind_param("si", $hashed_password, $user_id);

            if ($update_stmt->execute()) {
                // Regenerar sesión e iniciar sesión correctamente
                session_regenerate_id(true);
                $_SESSION['user_id']  = (int) $user_id;
                $_SESSION['username'] = $username;

                // Eliminar todos los tokens de reset del usuario
                $delete_stmt = $conn->prepare("DELETE FROM password_resets WHERE user_id = ?");
                $delete_stmt->bind_param("i", $user_id);
                $delete_stmt->execute();
                $delete_stmt->close();

                $response['message'] = 'Contraseña restablecida con éxito.';
                $response['success'] = true;
            } else {
                throw new Exception('Error al restablecer la contraseña.');
            }

            $update_stmt->close();
        } else {
            throw new Exception('Token inválido o expirado.');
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
