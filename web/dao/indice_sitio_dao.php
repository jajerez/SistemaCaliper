<?php
require '../auth/db.php';
require_once '../auth/security.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verificarRateLimit('indice_sitio', 20, 900);
    } catch (Exception $e) {
        http_response_code(429);
        echo $e->getMessage();
        $conn->close();
        exit;
    }

    $modelo    = trim((string) ($_POST['modelo'] ?? ''));
    $altura    = $_POST['altura'] ?? null;
    $edad      = $_POST['edad'] ?? null;
    $edadclave = $_POST['edadclave'] ?? null;

    if ($modelo === '' || strlen($modelo) > 100 || !is_numeric($altura) || !is_numeric($edad) || !is_numeric($edadclave)) {
        http_response_code(400);
        echo 'Datos inválidos para guardar el modelo.';
        $conn->close();
        exit;
    }

    $alturaF    = (float) $altura;
    $edadF      = (float) $edad;
    $edadclaveF = (float) $edadclave;

    $numero_proceso = uniqid();
    $stmt = $conn->prepare("INSERT INTO tbl_ahusa_modelo_sitio (numero_proceso, modelo, altura, edad, edadclave) VALUES (?, ?, ?, ?, ?)");

    if ($stmt === false) {
        http_response_code(500);
        echo 'Error interno al guardar el modelo.';
        $conn->close();
        exit;
    }

    $stmt->bind_param("ssddd", $numero_proceso, $modelo, $alturaF, $edadF, $edadclaveF);

    if ($stmt->execute()) {
        echo 'Modelo guardado exitosamente.';
    } else {
        http_response_code(500);
        echo 'Error al guardar el modelo.';
    }

    $stmt->close();
}

$conn->close();
?>
