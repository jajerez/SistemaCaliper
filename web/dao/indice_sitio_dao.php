<?php
require '../auth/db.php'; // Asegúrate de que la ruta sea correcta

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $modelo = $_POST['modelo'];
    $altura = $_POST['altura'];
    $edad = $_POST['edad'];
    $edadclave = $_POST['edadclave'];

    $numero_proceso = uniqid();
    $stmt = $conn->prepare("INSERT INTO tbl_ahusa_modelo_sitio (numero_proceso, modelo, altura, edad, edadclave) VALUES (?, ?, ?, ?, ?)");

    // Verifica si la preparación de la consulta fue exitosa
    if ($stmt === false) {
        die("Error en la preparación de la consulta: " . $conn->error);
    }

    // Enlaza los parámetros
    $stmt->bind_param("ssddd", $numero_proceso, $modelo, $altura, $edad, $edadclave);

    // Ejecuta la consulta y verifica si fue exitosa
    if ($stmt->execute()) {
        echo "Modelo guardado exitosamente.";
    } else {
        echo "Error al guardar el modelo: " . $stmt->error;
    }

    // Cierra la declaración
    $stmt->close();
}

// Cierra la conexión
$conn->close();
?>
