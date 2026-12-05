<?php
/**
 * Script de subida de archivos GeoJSON
 * 
 * Este script maneja la recepción, validación y almacenamiento de archivos
 * GeoJSON en el sistema. Organiza los archivos por fecha y mantiene un registro
 * de todas las operaciones de subida.
 * 
 * @package SistemaCaliper
 * @subpackage CapasUploaded
 * @version 1.0
 */

// Establecer el tipo de contenido de la respuesta como JSON
header('Content-Type: application/json');

require_once __DIR__ . '/../auth/security.php';

/**
 * Clase para manejar la subida y validación de archivos GeoJSON
 * 
 * Proporciona funcionalidad para:
 * - Validar archivos GeoJSON (estructura y tamaño)
 * - Organizar archivos por fecha en directorios separados
 * - Registrar operaciones en archivo de log
 * - Retornar respuestas JSON estructuradas
 */
class GeoFileHandler {
    /**
     * @var string Directorio base donde se almacenan los archivos subidos
     */
    private $uploadDir;
    
    /**
     * @var int Tamaño máximo permitido para los archivos (en bytes)
     */
    private $maxFileSize;
    
    /**
     * @var string Fecha actual en formato YYYY-MM-DD para organización de archivos
     */
    private $date;

    /**
     * Constructor de la clase
     * 
     * Inicializa las propiedades de la clase y crea la estructura de directorios
     * necesaria para almacenar los archivos organizados por fecha.
     * 
     * @return void
     */
    public function __construct() {
        // Directorio base para archivos geográficos
        $this->uploadDir = '../CapasUploaded/geo_files/';
        
        // Tamaño máximo: 1MB (1024 * 1024 bytes)
        $this->maxFileSize = 1024 * 1024;
        
        // Obtener la fecha actual para organizar archivos por día
        $this->date = date('Y-m-d');
        
        // Crear estructura de carpetas por fecha (ej: geo_files/2024-01-15/)
        $baseGeoDir = __DIR__ . '/geo_files/';
        if (!file_exists($baseGeoDir)) {
            mkdir($baseGeoDir, 0755, true);
        }
        $htaccessPath = $baseGeoDir . '.htaccess';
        if (!file_exists($htaccessPath)) {
            @file_put_contents(
                $htaccessPath,
                "<FilesMatch \"\\.(php|phtml|phar|cgi|pl|sh)$\">\n    Require all denied\n</FilesMatch>\nOptions -Indexes\n"
            );
        }

        $this->uploadDir .= $this->date . '/';
        if (!file_exists($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }

    /**
     * Método principal para procesar la subida de archivos
     * 
     * Coordina todo el proceso de subida: validación, guardado y registro.
     * Maneja excepciones y retorna una respuesta JSON estructurada.
     * 
     * @return array Respuesta JSON con el resultado de la operación:
     *               - success: (bool) true si la operación fue exitosa
     *               - filepath: (string) Ruta completa del archivo guardado (si success=true)
     *               - filename: (string) Nombre único del archivo guardado (si success=true)
     *               - timestamp: (string) Fecha y hora de la subida (si success=true)
     *               - error: (string) Mensaje de error descriptivo (si success=false)
     */
    public function handleUpload() {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception('Método no permitido');
            }

            verificarRateLimit('upload_capas', 15, 900);

            // Verificar si se recibió un archivo en la petición POST
            if (!isset($_FILES['file']) || ($_FILES['file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                throw new Exception('No se recibió ningún archivo válido');
            }

            $file = $_FILES['file'];
            
            // Validar el archivo (tamaño, formato JSON y estructura GeoJSON)
            $this->validateFile($file);

            // Procesar y guardar el archivo en el directorio correspondiente
            $savedFile = $this->saveFile($file);

            // Registrar la operación en el archivo de log
            $this->logUpload($savedFile);

            // Retornar respuesta de éxito con información del archivo
            return [
                'success' => true,
                'filepath' => $savedFile['path'],
                'filename' => $savedFile['name'],
                'timestamp' => date('Y-m-d H:i:s')
            ];

        } catch (Exception $e) {
            // Retornar respuesta de error con el mensaje de la excepción
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Valida el archivo subido
     * 
     * Realiza las siguientes validaciones:
     * 1. Verifica que el tamaño no exceda el límite permitido
     * 2. Comprueba que el contenido sea un JSON válido
     * 3. Valida que tenga la estructura GeoJSON correcta (type y features)
     * 
     * @param array $file Array con información del archivo subido ($_FILES['file'])
     * @return void
     * @throws Exception Si el archivo no cumple con alguna validación:
     *                  - Tamaño excede el máximo permitido
     *                  - No es un JSON válido
     *                  - No tiene estructura GeoJSON válida
     */
    private function validateFile($file) {
        // Validar tamaño del archivo
        if ($file['size'] > $this->maxFileSize) {
            throw new Exception('El archivo excede el tamaño máximo permitido (1MB)');
        }

        // Leer el contenido del archivo temporal
        $content = file_get_contents($file['tmp_name']);
        
        // Decodificar el JSON
        $geoJson = json_decode($content);

        // Verificar que sea un JSON válido
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception('El archivo no es un JSON válido');
        }

        // Validar estructura GeoJSON: debe tener 'type' y 'features'
        if (!isset($geoJson->type) || !isset($geoJson->features)) {
            throw new Exception('El archivo no tiene una estructura GeoJSON válida');
        }
    }

    /**
     * Guarda el archivo en el directorio de destino
     * 
     * Genera un nombre único para evitar conflictos, lee el contenido del archivo,
     * lo formatea como JSON legible y lo guarda en el directorio correspondiente
     * a la fecha actual.
     * 
     * @param array $file Array con información del archivo subido ($_FILES['file'])
     * @return array Información del archivo guardado:
     *               - name: (string) Nombre único generado para el archivo
     *               - path: (string) Ruta completa donde se guardó el archivo
     *               - size: (int) Tamaño del archivo guardado en bytes
     * @throws Exception Si no se puede guardar el archivo en el sistema de archivos
     */
    private function saveFile($file) {
        // Sanitizar el nombre original y forzar extensión segura .geojson (evita RCE y path traversal)
        $baseOriginal = pathinfo(basename((string) ($file['name'] ?? 'capa')), PATHINFO_FILENAME);
        $safeBase = preg_replace('/[^a-zA-Z0-9_-]/', '_', $baseOriginal);
        $safeBase = trim($safeBase, '_');
        if ($safeBase === '') {
            $safeBase = 'capa';
        }
        $safeBase = substr($safeBase, 0, 80);

        $uniqueName = uniqid('geo_', true) . '_' . $safeBase . '.geojson';
        $targetPath = $this->uploadDir . $uniqueName;

        // Leer el contenido del archivo temporal
        $content = file_get_contents($file['tmp_name']);
        
        // Decodificar el JSON para poder reformatearlo
        $geoJson = json_decode($content);
        
        // Guardar el archivo con formato JSON legible (JSON_PRETTY_PRINT)
        if (!file_put_contents($targetPath, json_encode($geoJson, JSON_PRETTY_PRINT))) {
            throw new Exception('Error al guardar el archivo');
        }

        // Retornar información del archivo guardado
        return [
            'name' => $uniqueName,
            'path' => $targetPath,
            'size' => filesize($targetPath)
        ];
    }

    /**
     * Registra la operación de subida en el archivo de log
     * 
     * Crea el directorio de logs si no existe y añade una entrada con:
     * - Timestamp de la operación
     * - Nombre del archivo
     * - Tamaño del archivo
     * - Ruta completa donde se guardó
     * 
     * @param array $fileInfo Array con información del archivo guardado:
     *                        - name: Nombre del archivo
     *                        - path: Ruta completa
     *                        - size: Tamaño en bytes
     * @return void
     */
    private function logUpload($fileInfo) {
        // Ruta del archivo de log
        $logFile = '../CapasUploaded/logs/uploads.log';
        $logDir = dirname($logFile);

        // Crear el directorio de logs si no existe
        if (!file_exists($logDir)) {
            mkdir($logDir, 0755, true);
        }

        // Formatear la entrada del log con información de la subida
        $logEntry = sprintf(
            "[%s] Archivo subido: %s, Tamaño: %d bytes, Ruta: %s\n",
            date('Y-m-d H:i:s'),
            $fileInfo['name'],
            $fileInfo['size'],
            $fileInfo['path']
        );

        // Añadir la entrada al final del archivo de log
        file_put_contents($logFile, $logEntry, FILE_APPEND);
    }
}

// Ejecutar el manejador de archivos
$handler = new GeoFileHandler();

// Retornar la respuesta JSON al cliente
echo json_encode($handler->handleUpload());