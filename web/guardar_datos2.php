<?php
require 'vendor/autoload.php';
require_once __DIR__ . '/auth/security.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'proceso' => 0, 'message' => 'Método no permitido.']);
    exit;
}

try {
    verificarRateLimit('guardar_datos', 10, 900);
} catch (Exception $e) {
    http_response_code(429);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'warning', 'proceso' => 0, 'message' => $e->getMessage()]);
    exit;
}

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__, 'var_entorno.env');
$dotenv->load();

$destinationPath = $_ENV['DESTINATION_PATH'];
$destinationPathVol = $_ENV['DESTINATION_PATH_VOL'];
$rutaBaseArchivo = $_ENV['DESTINATION_NAME'];

$extensionesPermitidas = ['xlsx', 'xls', 'csv'];
$limiteTamano = 2 * 1024 * 1024; // 2 MB en bytes

ob_start(); // Inicia el buffering de la salida

// Validar archivo de parcelas
if (isset($_FILES['archivoparcelas']) && $_FILES['archivoparcelas']['error'] === UPLOAD_ERR_OK) {
    $archivoTamano = (int) $_FILES['archivoparcelas']['size'];
    $extParcelas = strtolower((string) pathinfo((string) $_FILES['archivoparcelas']['name'], PATHINFO_EXTENSION));

    if (!in_array($extParcelas, $extensionesPermitidas, true)) {
        ob_clean();
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'warning',
            'proceso' => 0,
            'message' => 'Formato no permitido para la planilla de inventario. Solo se aceptan archivos .xlsx, .xls o .csv.'
        ]);
        exit;
    }

    if ($archivoTamano > $limiteTamano) {
        ob_clean();
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'warning',
            'proceso' => 0,
            'message' => 'Alerta. El archivo es mas grande que el limite permitido (2 MB). Por favor, intente con un archivo más pequeño.'
        ]);
        exit;
    }

    $archivoTmpPath = $_FILES['archivoparcelas']['tmp_name'];
    $spreadsheet = IOFactory::load($archivoTmpPath);
} else {
    $spreadsheet = new Spreadsheet();
}

// Validar archivo de funciones de volumen si fue subido
if (isset($_FILES['archivovolumen']) && $_FILES['archivovolumen']['error'] === UPLOAD_ERR_OK) {
    $tamVol = (int) $_FILES['archivovolumen']['size'];
    $extVol = strtolower((string) pathinfo((string) $_FILES['archivovolumen']['name'], PATHINFO_EXTENSION));
    if (!in_array($extVol, $extensionesPermitidas, true) || $tamVol > $limiteTamano) {
        ob_clean();
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'warning',
            'proceso' => 0,
            'message' => 'La planilla de volumen debe ser .xlsx/.xls/.csv y pesar máximo 2 MB.'
        ]);
        exit;
    }
}

// Crear y nombrar las hojas según lo requerido
$hojasNombres = ['Inventario','Modelo Altura', 'General', 'Validacion', 'Esquema Trozado', 'Modelo Ahusamiento'];
foreach ($hojasNombres as $index => $nombre) {
    if ($index === 0) {
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle($nombre);
    } else {
        $sheet = new \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet($spreadsheet, $nombre);
        $spreadsheet->addSheet($sheet);
    }
} 

// Supongamos que esto está al inicio de tu script PHP que procesa el formulario
$opcion1 = isset($_POST['opcion1']) ? ($_POST['opcion1'] == '1' ? 'si' : 'no') : 'No seleccionado';
$opcion2 = isset($_POST['opcion2']) ? ($_POST['opcion2'] == '1' ? 'si' : 'no') : 'No seleccionado';
$opcion3 = isset($_POST['opcion3']) ? ($_POST['opcion3'] == '1' ? 'si' : 'no') : 'No seleccionado';



$fecha = isset($_POST['fecha']) ? $_POST['fecha'] : 'Valor por defecto';



if ($fecha) {
    $fechaObjeto = DateTime::createFromFormat('Y-m-d', $fecha);
    if ($fechaObjeto) {
        // Formatear la fecha a "Marzo del 2022"
        $fechaFormateada = $fechaObjeto->format('F del Y'); // Salida: "March del 2022"
        
        // Para localizar en español puedes usar setlocale y strftime, aunque esto dependerá del entorno del servidor
        // setlocale(LC_TIME, 'es_ES.UTF-8'); // Establecer localización en español
        // $fechaFormateada = strftime("%B del %Y", $fechaObjeto->getTimestamp()); // Salida: "marzo del 2022"
        
        // Para PHP 8.0 y superior, puedes usar IntlDateFormatter para localizar la fecha
        $formatter = new IntlDateFormatter('es_ES', IntlDateFormatter::LONG, IntlDateFormatter::NONE);
        $fechaFormateada = $formatter->format($fechaObjeto); // Salida: "marzo del 2022"
    } else {
        $fechaFormateada = 'Fecha inválida';
    }
} else {
    $fechaFormateada = 'Valor por defecto';
}


// Escribir los datos en la primera hoja 'Modelo Altura' en la celda B2, B3, etc.
$datos = [
    'B2' =>  isset($_POST['nombre_inventario']) ? $_POST['nombre_inventario'] : 'Valor por defecto', 
    'B3' => isset($_POST['especie']) ? $_POST['especie'] : 'Valor por defecto', 
    'B4' =>  $fechaFormateada, 
    'B5' => isset($_POST['observaciones']) ? $_POST['observaciones'] : 'Valor por defecto', 
    'D1' => "Opciones" ,
    'D2' => "(1) Modelos Regresiones",
    'D3' => "(2) Estadigrafos",
    'D4' => "(3) Relacion DAP-H",
    'E2' => $opcion1,
    'E3' => $opcion2,
    'E4' => $opcion3,

    // Añadir más datos según sea necesario
];
$datosModeloSel = [
    'A2' => "Modelo (1-9)",
    'B2' => isset($_POST['Modeloaltura']) ? $_POST['Modeloaltura'] : 'Valor por defecto', 
    'B3' =>$_POST['opcionSitio'] == '1'  ?$_POST['modeloEditable2']: '',
    
    // Añadir más datos según sea necesario
];

$datosValidacion = [
    'A2' => "Variable",
    'A3' => "DAP (cm)",
    'A4' => "Altura total (m)",
    'A5' => "Altura poda (m)",
    'A6' => "% Altura de poda",
    'A7' => "Coeficiente esbeltez",
    'B2' => "Minimo ( < ) (1)",
    'C2' => "Maximo ( > ) (2)",
    'B3' => isset($_POST['dapmin']) ? $_POST['dapmin'] : 'Valor por defecto', 
    'C3' => isset($_POST['dapmax']) ? $_POST['dapmax'] : 'Valor por defecto', 
    'B4' => isset($_POST['altmin']) ? $_POST['altmin'] : 'Valor por defecto', 
    'C4' => isset($_POST['altmax']) ? $_POST['altmax'] : 'Valor por defecto', 
    'B5' => isset($_POST['altpodmi']) ? $_POST['altpodmi'] : 'Valor por defecto', 
    'C5' => isset($_POST['altpodmax']) ? $_POST['altpodmax'] : 'Valor por defecto', 
    'B6' => isset($_POST['porpodamin']) ? $_POST['porpodamin'] : 'Valor por defecto', 
    'C6' => isset($_POST['porpodmax']) ? $_POST['porpodmax'] : 'Valor por defecto', 
    'B7' => isset($_POST['coefmin']) ? $_POST['coefmin'] : 'Valor por defecto', 
    'C7' => isset($_POST['coefmax']) ? $_POST['coefmax'] : 'Valor por defecto', 
    // Añadir más datos según sea necesario
];

$datosModeloAhusaMiento = [
    
    'B2' => "1" ,
    'B3' => "Pino radiata",
    'B4' => "Muestra zona Concepcion",
    'B7' => "4,5355",
    'B8' => "-12,7521",
    'B9' => "17,5378",
    'B10' => "-8,1364",
    'B11' => "0",
    'B12' => "0",
    'B13' => "0",
    'B14' => "0",   

    // Añadir más datos según sea necesario
];



$sheetGeneral = $spreadsheet->getSheetByName('General');
$sheetModelo = $spreadsheet->getSheetByName('Modelo Altura');
$sheetValidacion = $spreadsheet->getSheetByName('Validacion');
$sheetEsquemaTroza = $spreadsheet->getSheetByName('Esquema Trozado');
$sheetModeloAhusamiento = $spreadsheet->getSheetByName('Modelo Ahusamiento');

if ($sheetModeloAhusamiento !== null) {
    foreach ($datosModeloAhusaMiento as $celda => $valor) {
        // Verificar si el valor puede ser tratado como numérico
        if (is_numeric(str_replace(',', '.', $valor))) {
            // Convertir la cadena con coma en flotante
            $valor = floatval(str_replace(',', '.', $valor));
        }
        $sheetModeloAhusamiento->setCellValue($celda, $valor);
    }
} else {
    echo "Hoja 'Modelo Ahusamiento' no encontrada.";
}

// Verificar que la hoja General Existe
if ($sheetGeneral !== null) {
    foreach ($datos as $celda => $valor) {
        $sheetGeneral->setCellValue($celda, $valor);
    }
} else {
    echo "Hoja 'General' no encontrada.";
}

// Verificar que la hoja ModeloAlturaExiste Existe
if ($sheetModelo !== null) {
    foreach ($datosModeloSel as $celda => $valor) {
        $sheetModelo->setCellValue($celda, $valor);
    }
} else {
    echo "Hoja 'General' no encontrada.";
}

if ($sheetValidacion !== null) {
    foreach ($datosValidacion as $celda => $valor) {
        $sheetValidacion->setCellValue($celda, $valor);
    }
} else {
    echo "Hoja 'General' no encontrada.";
}


if ($sheetEsquemaTroza !== null) {
    // Los datos directos se escriben en la hoja
    $sheetEsquemaTroza->setCellValue('B2', "20");
    $sheetEsquemaTroza->setCellValue('B3', "1");
    $sheetEsquemaTroza->setCellValue('B4', "8");

    $rowCount = 8;

    $datosProductos  = [
        ['Producto 1', '40', '5,1', '10', '1', '3', '1', 'm3', '1'],
        ['Producto 2', '30', '4,1', '10', '1', '3', '0', 'm3', '1'],
        ['Producto 3', '20', '3,2', '10', '1', '3', '0', 'm3', '1'],
        ["Producto 4", "10", "2,44", "0", "1", "9", "0", "m3", "1"],
        ["Producto 5", "0", "0", "0", "1", "9", "0", "m3", "1"],
        ["Producto 6", "0", "0", "0", "1", "9", "0", "m3", "1"],
        ["Producto 7", "0", "0", "0", "1", "9", "0", "m3", "1"],
        ["Producto 8", "0", "0", "0", "1", "9", "0", "m3", "1"],
        ["Producto 9", "0", "0", "0", "1", "9", "0", "m3", "1"],
        ['Producto 10', '10', '0', '0', '1', '9', '0', 'm3', '1']
    ];

    // Escribir los datos en la hoja
    foreach ($datosProductos as $productRow) {
        $columnIndex = 'A'; // Asumiendo que deseas comenzar en la columna 'A'
        foreach ($productRow as $cellValue) {
            // Convertir los valores numéricos correctamente
            if (is_numeric(str_replace(',', '.', $cellValue))) {
                // Reemplaza la coma por punto y convierte a tipo float
                $cellValue = floatval(str_replace(',', '.', $cellValue));
            }
            $sheetEsquemaTroza->setCellValue($columnIndex . $rowCount, $cellValue);
            $columnIndex++;
        }
        $rowCount++;
    }

}

$numero_proceso_raw = trim((string) ($_POST['numero_proceso'] ?? ''));
// Sanitizar numero_proceso para impedir path traversal e inyección de comandos
$numero_proceso = preg_replace('/[^a-zA-Z0-9._-]/', '', $numero_proceso_raw);
if ($numero_proceso === '' || $numero_proceso === '.' || $numero_proceso === '..') {
    $numero_proceso = date('YmdHis');
}
$numero_proceso = substr($numero_proceso, 0, 64);

// Guardar el archivo modificado
$writer = IOFactory::createWriter($spreadsheet, 'Xlsx');

$archivo = $_FILES['archivoparcelas'] ?? ['name' => 'inventario.xlsx'];
$archivoVolumen = $_FILES['archivovolumen'] ?? ['name' => 'volumen.xlsx', 'tmp_name' => ''];

// Sanitizar nombres originales (basename + solo caracteres seguros)
$baseParcelas = preg_replace('/[^a-zA-Z0-9._-]/', '_', (string) pathinfo(basename((string) $archivo['name']), PATHINFO_FILENAME));
$baseVolumen  = preg_replace('/[^a-zA-Z0-9._-]/', '_', (string) pathinfo(basename((string) $archivoVolumen['name']), PATHINFO_FILENAME));
if ($baseParcelas === '') {
    $baseParcelas = 'inventario';
}
if ($baseVolumen === '') {
    $baseVolumen = 'volumen';
}

$horaMinutoSegundo = date('His'); // Ejemplo: 192305 (19:23:05)
$nombreArchivoSalida  = substr($baseParcelas, 0, 80) . '_' . $numero_proceso . '_' . $horaMinutoSegundo . '.xlsx';
$nombreArchivoVolumen = substr($baseVolumen, 0, 80) . '_' . $numero_proceso . '_' . $horaMinutoSegundo . '.xlsx';

// El archivo se guardará con el nuevo nombre
$writer->save($nombreArchivoSalida);

$destinationPathArchivo = $destinationPath . $nombreArchivoSalida;
$destinationPathArchivoVolu = $destinationPathVol . $nombreArchivoVolumen;

if (!rename($nombreArchivoSalida, $destinationPathArchivo)) {
    error_log("Caliper: error moviendo archivo salida a $destinationPathArchivo");
}

$rutaTemporalVolumen = $archivoVolumen['tmp_name'] ?? '';
if ($rutaTemporalVolumen !== '' && is_uploaded_file($rutaTemporalVolumen)) {
    if (!move_uploaded_file($rutaTemporalVolumen, $destinationPathArchivoVolu)) {
        error_log("Caliper: error moviendo archivo volumen a $destinationPathArchivoVolu");
    }
}

$rutaTemporalArchivoPaso = 'zz_paso_' . $numero_proceso . '_' . $horaMinutoSegundo . '.txt';
$resultado = file_put_contents($rutaTemporalArchivoPaso, $nombreArchivoSalida);
if ($resultado === false) {
    ob_clean();
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'proceso' => 0, 'message' => 'Error interno al preparar el proceso.']);
    exit;
}

$nombreArchivoSinExtension = pathinfo($rutaBaseArchivo, PATHINFO_FILENAME); // zz_paso
$rutaFinalArchivoPaso = dirname($rutaBaseArchivo) . '/' . $nombreArchivoSinExtension . '_' . $numero_proceso . '_' . $horaMinutoSegundo . '.txt';
rename($rutaTemporalArchivoPaso, $rutaFinalArchivoPaso);

ob_clean();

// Escapar cada argumento individualmente con escapeshellarg() (previene inyección de comandos)
$command = '/usr/bin/env bash /Openfields/bash/ejecuta_validador_jaime.sh '
    . escapeshellarg($numero_proceso) . ' '
    . escapeshellarg($horaMinutoSegundo) . ' '
    . escapeshellarg($nombreArchivoVolumen);

$output = shell_exec($command);
                


$response = [
    'status' => 'success',
    'proceso'=> $numero_proceso,
    'message' => 'Planillas de Inventario y de Funciones de Volumen enviadas al servidor. Los resultados se entregan en la pestaña de resultados. Este proceso puede demorar varios minutos dependiendo de la cantidad de árboles. Por lo mismo, consulte varias veces la pestaña de resultados... Y no olvide guardar el numero de proceso!',
    'fileLocation' => '/ruta/del/archivo/archivo_Validar.xlsx'
];

header('Content-Type: application/json');
echo json_encode($response);
exit;

?>
