<?php 

//console.log("Respuesta del servidor: " + $directoryPath1 );
$output = '';
if (isset($_POST['directoryPath'])) {
    $directoryPath1 =$_POST['directoryPath'];
    if (is_dir($directoryPath1)) {
        $archivos = scandir($directoryPath1); 
        $num = 0;
        $output = '';
        for ($i = 0; $i < count($archivos); $i++) {
            if (pathinfo($archivos[$i], PATHINFO_EXTENSION) == "zip" or pathinfo($archivos[$i], PATHINFO_EXTENSION) == "pro") {
                $num++;
                $output .= '<tr>';
                $output .= '<th scope="row">' . $num . '</th>';
                $output .= '<td>' . (pathinfo($archivos[$i], PATHINFO_EXTENSION) == "zip" ? $archivos[$i] : substr($archivos[$i], 0, strlen($archivos[$i]) - 4)) . '</td>';
                
                $fecha = substr($archivos[$i], 0, 8);
                $hora = substr($archivos[$i], 9, 6);
                $fechaFormateada = substr($fecha, 0, 2) . '-' . substr($fecha, 2, 2) . '-' . substr($fecha, 4, 4);
                $horaFormateada = substr($hora, 0, 2) . ':' . substr($hora, 2, 2) . ':' . substr($hora, 4, 2);
                $output .= '<td>' . $fechaFormateada . ' ' . $horaFormateada . '</td>';
                
                $info = pathinfo($archivos[$i]);
                $nombreBase = $info['filename'];
                $ultimosCuatro = substr($nombreBase, -4);
                if ($info['extension'] == "zip") {
                    if ($ultimosCuatro === '_SV_') {
                        $estado = "Validacion con observaciones";
                    } elseif (strpos($nombreBase, '_inprocess') !== false) {
                        $estado = "En proceso";
                    } else {
                        $estado = "Validacion Correcta"; 
                    }
                } else {
                    $estado = "Validacion Correcta";
                }
                $output .= '<td>' . $estado . '</td>';
                
                if (strpos($nombreBase, '_inprocess') === false) {
                    $output .= '<td><a title="Descargar Archivo" href="' . $directoryPath1 . '/' . $archivos[$i] . '" download="' . $archivos[$i] . '"><span class="fas fa-download" aria-hidden="true" style="color: blue; font-size:18px;text-align:center;"></span></a></td>';
                } else {
                    $output .= '<td></td>';
                }

                
                $output .= '</tr>';
            } 
        }   
    }

} else {
    echo "No se proporcionó un numero de proceso Valido";
}

echo $output;
?>
