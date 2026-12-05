<?php
// Listado seguro de reportes: confinado estrictamente a web/Reportes/<carpeta_valida>
$output = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['directoryPath'])) {
    $rawPath = trim((string) $_POST['directoryPath']);

    // Solo permitir exactamente "Reportes/<identificador>" sin "..", "/" ni caracteres peligrosos
    if (preg_match('#^Reportes/([a-zA-Z0-9._-]{1,80})$#', $rawPath, $matches)) {
        $subcarpeta = $matches[1];
        if ($subcarpeta !== '.' && $subcarpeta !== '..') {
            $baseReportes = realpath(__DIR__ . '/Reportes');
            $targetDir    = $baseReportes !== false ? realpath($baseReportes . DIRECTORY_SEPARATOR . $subcarpeta) : false;

            if (
                $baseReportes !== false
                && $targetDir !== false
                && is_dir($targetDir)
                && strpos($targetDir, $baseReportes . DIRECTORY_SEPARATOR) === 0
            ) {
                $archivos = scandir($targetDir);
                if (is_array($archivos)) {
                    // Filtrar solo .zip y .pro y ordenar cronológicamente (más antiguo = 1, más reciente = N)
                    $validos = [];
                    foreach ($archivos as $archivo) {
                        $ext = strtolower((string) pathinfo($archivo, PATHINFO_EXTENSION));
                        if ($ext !== 'zip' && $ext !== 'pro') {
                            continue;
                        }
                        if (preg_match('/^(\d{2})(\d{2})(\d{4})_(\d{6})/', $archivo, $m)) {
                            // Clave ordenable YYYYMMDDHHMMSS
                            $sortKey = $m[3] . $m[2] . $m[1] . $m[4];
                        } else {
                            $mtime = @filemtime($targetDir . DIRECTORY_SEPARATOR . $archivo);
                            $sortKey = $mtime !== false ? date('YmdHis', $mtime) : '00000000000000';
                        }
                        $validos[] = [
                            'archivo' => $archivo,
                            'ext'     => $ext,
                            'sortKey' => $sortKey,
                        ];
                    }

                    usort($validos, static function (array $a, array $b): int {
                        return strcmp($a['sortKey'], $b['sortKey']);
                    });

                    $num = 0;
                    foreach ($validos as $item) {
                        $archivo = $item['archivo'];
                        $ext     = $item['ext'];
                        $sortKey = $item['sortKey'];

                        $num++;
                        $nombreMostrado = ($ext === 'zip')
                            ? $archivo
                            : substr($archivo, 0, max(0, strlen($archivo) - 4));

                        $fecha = substr($archivo, 0, 8);
                        $hora  = substr($archivo, 9, 6);
                        $fechaFormateada = substr($fecha, 0, 2) . '-' . substr($fecha, 2, 2) . '-' . substr($fecha, 4, 4);
                        $horaFormateada  = substr($hora, 0, 2) . ':' . substr($hora, 2, 2) . ':' . substr($hora, 4, 2);

                        $nombreBase   = (string) pathinfo($archivo, PATHINFO_FILENAME);
                        $ultimosCuatro = substr($nombreBase, -4);
                        $badgeClase = 'caliper-badge-ok';
                        if ($ext === 'zip') {
                            if ($ultimosCuatro === '_SV_') {
                                $estado = 'Validacion con observaciones';
                                $badgeClase = 'caliper-badge-warn';
                            } elseif (strpos($nombreBase, '_inprocess') !== false) {
                                $estado = 'En proceso';
                                $badgeClase = 'caliper-badge-proc';
                            } else {
                                $estado = 'Validacion Correcta';
                            }
                        } else {
                            $estado = 'Validacion Correcta';
                        }

                        $safeNombre = htmlspecialchars($nombreMostrado, ENT_QUOTES, 'UTF-8');
                        $safeFecha  = htmlspecialchars($fechaFormateada . ' ' . $horaFormateada, ENT_QUOTES, 'UTF-8');
                        $safeEstado = htmlspecialchars($estado, ENT_QUOTES, 'UTF-8');
                        $safeOrder  = htmlspecialchars($sortKey, ENT_QUOTES, 'UTF-8');

                        $output .= '<tr>';
                        $output .= '<th scope="row">' . $num . '</th>';
                        $output .= '<td class="caliper-file-cell">' . $safeNombre . '</td>';
                        $output .= '<td data-order="' . $safeOrder . '" class="caliper-date-cell">' . $safeFecha . '</td>';
                        $output .= '<td><span class="caliper-status-badge ' . $badgeClase . '">' . $safeEstado . '</span></td>';

                        if (strpos($nombreBase, '_inprocess') === false) {
                            $href = 'Reportes/' . rawurlencode($subcarpeta) . '/' . rawurlencode($archivo);
                            $safeDownload = htmlspecialchars($archivo, ENT_QUOTES, 'UTF-8');
                            $output .= '<td><a class="caliper-download-btn" title="Descargar Archivo" href="' . $href . '" download="' . $safeDownload . '"><span class="fas fa-download" aria-hidden="true"></span></a></td>';
                        } else {
                            $output .= '<td></td>';
                        }

                        $output .= '</tr>';
                    }
                }
            }
        }
    }
} else {
    echo 'No se proporcionó un numero de proceso Valido';
}

echo $output;
?>
