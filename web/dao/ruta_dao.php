<?php
// ****** Este Script PHP pertenece al sistema de "calculadora de ruta" Y Se encarga eentre otros: ***
// - De registrar los eventos de subida y bajada, para tener estadísticas de uso.
// Escrito por Juan Andrés Jerez Balmaceda... Septiembre 2024.
// *************************************************************************************************** 

require_once '../auth/db.php'; // Asegúrate de que la ruta sea correcta y apunte a tu archivo db.php

// Verificar si se recibió una solicitud POST con una acción
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? null;
    // Verificar que la conexión a la base de datos esté establecida
    if ($conn->connect_error) {
        http_response_code(500);
        echo "Error interno de conexión.";
        exit;
    }

    // Ejecutar diferentes acciones en función del tipo de evento
    if ($action === 'export_excel') {
        $query = "SELECT MAX(clicks_excel) AS max_clicks FROM contador WHERE pagina = 'index.php'";
        $result = $conn->query($query);

        if ($result && $row = $result->fetch_assoc()) {
            $max_clicks = $row['max_clicks'];

            // Sumar uno al valor máximo
            $new_clicks = $max_clicks + 1;

            // Actualizar el valor en la base de datos
            $stmt = $conn->prepare("UPDATE contador SET clicks_excel = ? WHERE pagina = 'index.php'");
            $stmt->bind_param("i", $new_clicks);
            $stmt->execute();
            //if ($stmt->execute()) {
            //    echo "Ícono clickeado. Nuevo valor de icon_clicks: $new_clicks";
            //} else {
            //    echo "Error al actualizar icon_clicks: " . $stmt->error;
            //}
        } else {
            echo "Error al obtener el valor máximo de icon_clicks.";
        }
    } elseif ($action === 'export_kml') {
        // Incrementar contador para el botón "Exportar a KML"
        $query = "SELECT MAX(clicks_kml) AS max_clicks FROM contador WHERE pagina = 'index.php'";
        $result = $conn->query($query);

        if ($result && $row = $result->fetch_assoc()) {
            $max_clicks = $row['max_clicks'];

            // Sumar uno al valor máximo
            $new_clicks = $max_clicks + 1;

            // Actualizar el valor en la base de datos
            $stmt = $conn->prepare("UPDATE contador SET clicks_kml = ? WHERE pagina = 'index.php'");
            $stmt->bind_param("i", $new_clicks);

            $stmt->execute();
            //if ($stmt->execute()) {
            //    echo "Ícono clickeado. Nuevo valor de icon_clicks: $new_clicks";
            //} else {
            //    echo "Error al actualizar icon_clicks: " . $stmt->error;
            //}
        } else {
            echo "Error al obtener el valor máximo de icon_clicks.";
        }
    } elseif ($action === 'increment_clicks') {
        $query = "SELECT MAX(icon_clicks) AS max_clicks FROM contador WHERE pagina = 'index.php'";
        $result = $conn->query($query);

        if ($result && $row = $result->fetch_assoc()) {
            $max_clicks = $row['max_clicks'];

            // Sumar uno al valor máximo
            $new_clicks = $max_clicks + 1;

            // Actualizar el valor en la base de datos
            $stmt = $conn->prepare("UPDATE contador SET icon_clicks = ? WHERE pagina = 'index.php'");
            $stmt->bind_param("i", $new_clicks);

            $stmt->execute();
            //if ($stmt->execute()) {
            //    echo "Ícono clickeado. Nuevo valor de icon_clicks: $new_clicks";
            //} else {
            //    echo "Error al actualizar icon_clicks: " . $stmt->error;
            //}
        } else {
            echo "Error al obtener el valor máximo de icon_clicks.";
        }
    }elseif ($action === 'increment_visits') {
        $query = "SELECT MAX(visitas) AS max_clicks FROM contador WHERE pagina = 'index.php'";
        $result = $conn->query($query);

        if ($result && $row = $result->fetch_assoc()) {
            $max_clicks = $row['max_clicks'];

            // Sumar uno al valor máximo
            $new_clicks = $max_clicks + 1;

            // Actualizar el valor en la base de datos
            $stmt = $conn->prepare("UPDATE contador SET visitas = ? WHERE pagina = 'index.php'");
            $stmt->bind_param("i", $new_clicks);

            $stmt->execute();
            //if ($stmt->execute()) {
            //    echo "Ícono clickeado. Nuevo valor de icon_clicks: $new_clicks";
            //} else {
            //    echo "Error al actualizar icon_clicks: " . $stmt->error;
            //}
            echo json_encode(['success' => true, 'visits' => $new_clicks]);
        } else {
            echo "Error al obtener el valor máximo de icon_clicks.";
        }
    }
    else {
        echo "Acción no reconocida.";
    }

    // Cerrar la conexión
    if (isset($stmt) && $stmt) {
        $stmt->close();
    }
    $conn->close();
} else {
    echo "Solicitud inválida.";
}
