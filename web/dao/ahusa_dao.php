<?php
// ****** Este Script PHP maneja el sistema de conteo de visitas para AHUSA/Calyper ***
// - Registra eventos diarios de visitas y uso del sistema
// Escrito por Juan Andrés Jerez Balmaceda... Febrero 2025.
// *************************************************************************************************** 

require_once '../auth/db.php';
require_once '../auth/security.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? null;
    $fechaRaw = trim((string) ($_POST['fecha'] ?? ''));
    $fecha = preg_match('/^\d{4}-\d{2}-\d{2}$/', $fechaRaw) ? $fechaRaw : date('Y-m-d');

    // Obtener la IP real de conexión (sin confiar en X-Forwarded-For falsificable)
    $ip = obtenerIpCliente();

    if ($conn->connect_error) {
        http_response_code(500);
        echo json_encode(['error' => 'Error interno de conexión']);
        exit;
    }

    // Función helper modificada para evitar IPs duplicadas
    function actualizarContadorDiario($conn, $tipo_contador, $fecha, $ip, $aplicacion) {
        // Primero verificamos si la IP ya existe para esa fecha y tipo
        $sqlCheck = "SELECT ip_visitante FROM visitas_diarias 
                    WHERE fecha = ? AND tipo_visita = ?";
        $stmtCheck = $conn->prepare($sqlCheck);
        $stmtCheck->bind_param("ss", $fecha, $tipo_contador);
        $stmtCheck->execute();
        $result = $stmtCheck->get_result();
        $row = $result->fetch_assoc();

        if ($row) {
            // Si existe un registro, verificamos si la IP ya está incluida
            $ips_existentes = explode(',', $row['ip_visitante']);
            if (!in_array($ip, $ips_existentes)) {
                // Si la IP no existe, la agregamos
                $sql = "UPDATE visitas_diarias 
                        SET cantidad = cantidad + 1,
                            ip_visitante = CASE 
                                WHEN ip_visitante IS NULL OR ip_visitante = '' THEN ?
                                ELSE CONCAT(ip_visitante, ',', ?)
                            END
                        WHERE fecha = ? AND tipo_visita = ? AND aplicacion = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssss", $ip, $ip, $fecha, $tipo_contador, $aplicacion);
            } else {
                // Si la IP ya existe, no hacemos nada
                return true;
            }
        } else {
            // Si no existe registro para esa fecha y tipo, lo creamos
            $sql = "INSERT INTO visitas_diarias (fecha, tipo_visita, cantidad, ip_visitante, aplicacion) 
                    VALUES (?, ?, 1, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssss", $fecha, $tipo_contador, $ip, $aplicacion);
        }
        
        return $stmt->execute();
    }

    // Manejar las diferentes acciones
    switch($action) {
        case 'increment_visits_ahusa':
            if(actualizarContadorDiario($conn, 'visitas_generales', $fecha, $ip, 'CalyperAhusa')) {
                echo json_encode(['success' => true]);
            }
            break;

        case 'increment_home_unic':
            if(actualizarContadorDiario($conn, 'visitas_unicas', $fecha, $ip, 'CalyperAhusa')) {
                echo json_encode(['success' => true]);
            }
            break;

        case 'increment_Ej_Reportes':
            if(actualizarContadorDiario($conn, 'ejemplos_reportes', $fecha, $ip, 'CalyperAhusa')) {
                echo json_encode(['success' => true]);
            }
            break;

        case 'increment_arch_trabajo':
            if(actualizarContadorDiario($conn, 'archivos_trabajo', $fecha, $ip, 'CalyperAhusa')) {
                echo json_encode(['success' => true]);
            }
            break;

        case 'increment_manual_uso':
            if(actualizarContadorDiario($conn, 'manual_uso', $fecha, $ip, 'CalyperAhusa')) {
                echo json_encode(['success' => true]);
            }
            break;

        case 'increment_proc_ejec':
            if(actualizarContadorDiario($conn, 'procesar_ejecucion', $fecha, $ip, 'CalyperAhusa')) {
                echo json_encode(['success' => true]);
            }
            break;

        case 'increment_calc_sitio':
            if(actualizarContadorDiario($conn, 'calculadora_sitio', $fecha, $ip, 'CalyperAhusa')) {
                echo json_encode(['success' => true]);
            }
            break;

        case 'increment_demo_mode':
            if(actualizarContadorDiario($conn, 'Ingreso_Directo', $fecha, $ip, 'CalyperAhusa')) {
                echo json_encode(['success' => true]);
            }
            break;

        case 'increment_download_button':
            if(actualizarContadorDiario($conn, 'Ingreso_QueEsCaliper', $fecha, $ip, 'CalyperAhusa')) {
                echo json_encode(['success' => true]);
            }
            break;

        // Nuevos casos para rutaalpredio
        case 'increment_ruta_calcular':
            if(actualizarContadorDiario($conn, 'ruta_calcular', $fecha, $ip, 'RutaalPredio')) {
                echo json_encode(['success' => true]);
            }
            break;

        case 'increment_ruta_limpiar':
            if(actualizarContadorDiario($conn, 'ruta_limpiar', $fecha, $ip, 'RutaalPredio')) {
                echo json_encode(['success' => true]);
            }
            break;

        case 'increment_ruta_excel':
            if(actualizarContadorDiario($conn, 'ruta_excel', $fecha, $ip, 'RutaalPredio')) {
                echo json_encode(['success' => true]);
            }
            break;

        case 'increment_ruta_kml':
            if(actualizarContadorDiario($conn, 'ruta_kml', $fecha, $ip, 'RutaalPredio')) {
                echo json_encode(['success' => true]);
            }
            break;

        case 'increment_ruta_camino_kml':
            if(actualizarContadorDiario($conn, 'ruta_camino_kml', $fecha, $ip, 'RutaalPredio')) {
                echo json_encode(['success' => true]);
            }
            break;



            default:
            echo json_encode(['error' => 'Acción no reconocida']);
            break;
    }

    // Cerrar la conexión
    $conn->close();
} else {
    echo json_encode(['error' => 'Solicitud inválida']);
}

// Función para obtener estadísticas
function obtenerEstadisticas($conn, $fecha_inicio = null, $fecha_fin = null) {
    $sql = "SELECT fecha, tipo_visita, cantidad, ip_visitante 
            FROM visitas_diarias 
            WHERE fecha BETWEEN ? AND ?
            ORDER BY fecha DESC, tipo_visita";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $fecha_inicio, $fecha_fin);
    $stmt->execute();
    
    $resultado = $stmt->get_result();
    return $resultado->fetch_all(MYSQLI_ASSOC);
}