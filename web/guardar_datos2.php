<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__, 'var_entorno.env');
$dotenv->load();

$destinationPath = $_ENV['DESTINATION_PATH'];
$destinationPathVol= $_ENV['DESTINATION_PATH_VOL'];
//$rutaFinalArchivoPaso = $_ENV['DESTINATION_NAME'];
$rutaBaseArchivo = $_ENV['DESTINATION_NAME'];

ob_start(); // Inicia el buffering de la salida
// Asegúrate de que el archivo se ha cargado correctamente

if ($_FILES['archivoparcelas']['error'] === UPLOAD_ERR_OK) {
    // Verificar el tamaño del archivo
    $archivoTamano = $_FILES['archivoparcelas']['size'];
    $limiteTamano = 0.5 * 1024 * 1024; // 2 MB en bytes

    if ($archivoTamano > $limiteTamano) {
        
       
        $responseFinal = [
            'status' => 'warning',
            'proceso'=> 0,
            'message' => 'Alerta. El archivo es mas grande que el limite permitido 2 MB. Por favor, intente con un archivo más pequeño.',
            'fileLocation' => '/ruta/del/archivo/archivo_Validar.xlsx'
        ];
        echo json_encode($responseFinal);
        exit;
    }

    // Cargar el archivo Excel
    $archivoTmpPath = $_FILES['archivoparcelas']['tmp_name'];
    $spreadsheet = IOFactory::load($archivoTmpPath);
} else {
    // Si no se carga un archivo, crea un nuevo documento Excel
    $spreadsheet = new Spreadsheet();
}

// Asegúrate de que el archivo se ha cargado correctamente
if ($_FILES['archivoparcelas']['error'] === UPLOAD_ERR_OK) {
    // Cargar el archivo Excel
    $archivoTmpPath = $_FILES['archivoparcelas']['tmp_name'];
    $spreadsheet = IOFactory::load($archivoTmpPath);
} else {
    // Si no se carga un archivo, crea un nuevo documento Excel
    $spreadsheet = new Spreadsheet();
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

$numero_proceso = isset($_POST['numero_proceso']) ? $_POST['numero_proceso'] : '';

// Guardar el archivo modificado
$writer = IOFactory::createWriter($spreadsheet, 'Xlsx');

$archivo = $_FILES['archivoparcelas'];
$archivoVolumen = $_FILES['archivovolumen'];

// Obtener el nombre del archivo original
$horaMinutoSegundo = date('His'); // Ejemplo: 192305 (19:23:05)
$nombreArchivoSalida = pathinfo($archivo['name'], PATHINFO_FILENAME) . "_" . $numero_proceso ."_".$horaMinutoSegundo. '.xlsx';
$nombreArchivoVolumen = pathinfo($archivoVolumen['name'], PATHINFO_FILENAME) . "_" . $numero_proceso ."_".$horaMinutoSegundo. '.xlsx';

// El archivo se guardará con el nuevo nombre
$writer->save($nombreArchivoSalida);

echo "Archivo procesado y guardado como " . $nombreArchivoSalida."<br>";


// Ruta destino donde deseas mover el archivo
#$destinationPath = '/home/jjerez/Openfields/caliper_valida/arc_validacion/archivo_Validar.xlsx';
//$destinationPath = '/Openfields/CALYPER_Valida/Parcelas_Inventario/archivo_Validar.xlsx';

$destinationPathArchivo=$destinationPath.$nombreArchivoSalida;
$destinationPathArchivoVolu=$destinationPathVol.$nombreArchivoVolumen;

// Mover el archivo

if (rename($nombreArchivoSalida, $destinationPathArchivo)) {
    echo "File successfully moved to $destinationPathArchivo<br>";
} else {
    echo "Failed to move the file to $destinationPathArchivo<br>";
}

$rutaTemporalVolumen = $_FILES['archivovolumen']['tmp_name'];

if (move_uploaded_file($rutaTemporalVolumen, $destinationPathArchivoVolu)) {
    echo "Archivo subido exitosamente a: $rutaDestino";
} else {
    echo "Error al mover el archivo al directorio destino.";
}

// La ruta donde temporalmente se guardará el archivo de texto
//$rutaTemporalArchivoPaso = "zz_paso.txt"; // Esta es una ruta temporal en el mismo directorio que el script


$rutaTemporalArchivoPaso = "zz_paso_" . $numero_proceso ."_".$horaMinutoSegundo. ".txt"; // El número de proceso se agrega antes de la extensión


// La ruta final donde se moverá el archivo de texto zz_paso.txt



$resultado = file_put_contents($rutaTemporalArchivoPaso, $nombreArchivoSalida);

if ($resultado === false) {
    echo "Hubo un error al escribir en el archivo zz_paso.txt<br>";
    exit; // Terminar el script si hubo un error
}
$nombreArchivoSinExtension = pathinfo($rutaBaseArchivo, PATHINFO_FILENAME); // zz_paso

// Concatenar el número de proceso y la extensión .txt
$rutaFinalArchivoPaso = dirname($rutaBaseArchivo) . '/' . $nombreArchivoSinExtension . '_' . $numero_proceso."_".$horaMinutoSegundo. '.txt';


if (!rename($rutaTemporalArchivoPaso, $rutaFinalArchivoPaso)) {
    echo "Hubo un error al mover el archivo zz_paso.txt a la ubicación final<br>";
} else {
    echo "El archivo zz_paso.txt se movió correctamente a la ubicación final<br>";
}

ob_clean();



$command = escapeshellcmd("bash /Openfields/bash/ejecuta_validador_jaime.sh '$numero_proceso' '$horaMinutoSegundo' '$nombreArchivoVolumen'");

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
