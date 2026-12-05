<?php
require_once __DIR__ . '/security.php';
iniciarSesionSegura();
require 'db.php'; // Archivo con la conexión a la base de datos

$token = trim($_GET['token'] ?? '');
if ($token === '' || !preg_match('/^[a-f0-9]{20,128}$/i', $token)) {
    http_response_code(400);
    echo "Token inválido o el correo ya ha sido confirmado.";
    $conn->close();
    exit;
}

$stmt = $conn->prepare("SELECT id, username FROM usuarios WHERE token = ? AND is_active = 0");
$stmt->bind_param("s", $token);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->bind_result($user_id, $username);
    $stmt->fetch();

    $update_stmt = $conn->prepare("UPDATE usuarios SET is_active = 1, token = '' WHERE id = ?");
    $update_stmt->bind_param("i", $user_id);
    if ($update_stmt->execute()) {
        // Regenerar ID de sesión y crear sesión para el usuario
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user_id;
        $_SESSION['username'] = $username;

        // Mostrar pop-up y redirigir después de unos segundos
        echo '
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Confirmación Exitosa</title>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.2.0/mdb.min.css">
            <style>
                .modal {
                    display: block;
                    position: fixed;
                    z-index: 9999;
                    left: 0;
                    top: 0;
                    width: 100%;
                    height: 100%;
                    overflow: auto;
                    background-color: rgba(0,0,0,0.5);
                }
                .modal-content {
                    background-color: #333;
                    color: white;
                    margin: 15% auto;
                    padding: 20px;
                    border: 1px solid #888;
                    width: 80%;
                    text-align: center;
                    border-radius: 10px;
                }
            </style>
        </head>
        <body>
            <div id="myModal" class="modal">
                <div class="modal-content">
                    <h2>¡Gracias por ingresar al sistema Ahusa!</h2>
                    <p>Podrá ingresar a todas las características para un usuario registrado.</p>
                </div>
            </div>
            <script>
                setTimeout(function() {
                    window.location.href = "https://ahusa.cl";
                }, 5000); // Redirigir después de 5 segundos
            </script>
        </body>
        </html>';
    } else {
        echo "Error al confirmar el correo electrónico.";
    }
    $update_stmt->close();
} else {
    echo "Token inválido o el correo ya ha sido confirmado.";
}

$stmt->close();
$conn->close();
?>
