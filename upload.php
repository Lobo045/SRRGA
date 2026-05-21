<?php

// -------------------------------------------------------------------------
// Configuración
// -------------------------------------------------------------------------
const API_KEY       = 'Metalica840404$';   // debe coincidir con el C#
const MAX_TXT_SIZE  = 5  * 1024 * 1024;        // 5 MB
const MAX_ZIP_SIZE  = 100 * 1024 * 1024;        // 100 MB
const UPLOAD_ROOT   = _DIR_ . '/uploads';

// -------------------------------------------------------------------------
// Headers de respuesta
// -------------------------------------------------------------------------
header('Content-Type: application/json; charset=utf-8');

// -------------------------------------------------------------------------
// 1. Solo aceptar POST
// -------------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, 'error', 'Método no permitido.');
}

// -------------------------------------------------------------------------
// 2. Validar API Key
// -------------------------------------------------------------------------
$apiKey = $_SERVER['HTTP_X_API_KEY'] ?? '';
if ($apiKey !== API_KEY) {
    respond(401, 'error', 'API key inválida o ausente.');
}

// -------------------------------------------------------------------------
// 3. Verificar que llegaron ambos archivos
// -------------------------------------------------------------------------
if (empty($_FILES['data_file']) || empty($_FILES['images_zip'])) {
    respond(400, 'error', 'Se requieren los campos: data_file e images_zip.');
}

$txtFile = $_FILES['data_file'];
$zipFile = $_FILES['images_zip'];

// -------------------------------------------------------------------------
// 4. Verificar errores de subida de PHP
// -------------------------------------------------------------------------
check_upload_error($txtFile, 'data_file');
check_upload_error($zipFile, 'images_zip');

// -------------------------------------------------------------------------
// 5. Validar tipos MIME
// -------------------------------------------------------------------------
$txtMime = mime_content_type($txtFile['tmp_name']);
$zipMime = mime_content_type($zipFile['tmp_name']);

if (!in_array($txtMime, ['text/plain', 'application/octet-stream'])) {
    respond(400, 'error', "data_file debe ser texto plano. Recibido: $txtMime");
}

if (!in_array($zipMime, ['application/zip', 'application/x-zip-compressed', 'application/octet-stream'])) {
    respond(400, 'error', "images_zip debe ser un archivo ZIP. Recibido: $zipMime");
}

// -------------------------------------------------------------------------
// 6. Validar tamaños
// -------------------------------------------------------------------------
if ($txtFile['size'] > MAX_TXT_SIZE) {
    respond(400, 'error', 'data_file supera el límite de 5 MB.');
}

if ($zipFile['size'] > MAX_ZIP_SIZE) {
    respond(400, 'error', 'images_zip supera el límite de 100 MB.');
}

// -------------------------------------------------------------------------
// 7. Crear carpeta destino con ID único
// -------------------------------------------------------------------------
$recordId  = $POST['record_id'] ?? uniqid('upload', true);
$recordId  = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $recordId); // sanear el ID
$uploadDir = UPLOAD_ROOT . '/' . $recordId;
$imagesDir = $uploadDir . '/images';

if (!mkdir($imagesDir, 0755, true) && !is_dir($imagesDir)) {
    respond(500, 'error', 'No se pudo crear el directorio de destino.');
}

// -------------------------------------------------------------------------
// 8. Guardar el archivo de texto
// -------------------------------------------------------------------------
$txtDestination = $uploadDir . '/registrations.txt';

if (!move_uploaded_file($txtFile['tmp_name'], $txtDestination)) {
    respond(500, 'error', 'Error al guardar registrations.txt.');
}

// -------------------------------------------------------------------------
// 9. Extraer el ZIP de imágenes
// -------------------------------------------------------------------------
$zip = new ZipArchive();
$openResult = $zip->open($zipFile['tmp_name']);

if ($openResult !== true) {
    respond(500, 'error', "No se pudo abrir el ZIP. Código: $openResult");
}

// Extraer solo imágenes válidas, ignorar cualquier otra cosa
$allowedImageExts = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
$extractedCount   = 0;

for ($i = 0; $i < $zip->numFiles; $i++) {
    $entry    = $zip->getNameIndex($i);
    $ext      = strtolower(pathinfo($entry, PATHINFO_EXTENSION));
    $basename = basename($entry);   // nunca guardar rutas del zip, solo el nombre

    // Ignorar directorios, archivos ocultos y extensiones no permitidas
    if (!$basename || str_starts_with($basename, '.') || !in_array($ext, $allowedImageExts)) {
        continue;
    }

    $destPath = $imagesDir . '/' . $basename;

    // Extraer el archivo individual
    $stream = $zip->getStream($entry);
    if ($stream) {
        file_put_contents($destPath, stream_get_contents($stream));
        fclose($stream);
        $extractedCount++;
    }
}

$zip->close();

if ($extractedCount === 0) {
    respond(400, 'error', 'El ZIP no contenía imágenes válidas (jpg, png, gif, bmp, webp).');
}

// -------------------------------------------------------------------------
// 10. Respuesta exitosa
// -------------------------------------------------------------------------
respond(200, 'ok', 'Archivos recibidos correctamente.', [
    'id'               => $recordId,
    'txt_path'         => "uploads/$recordId/registrations.txt",
    'images_path'      => "uploads/$recordId/images/",
    'images_extracted' => $extractedCount,
]);


// -------------------------------------------------------------------------
// Helpers
// -------------------------------------------------------------------------

function respond(int $httpCode, string $status, string $message, array $extra = []): never
{
    http_response_code($httpCode);
    echo json_encode(array_merge(
        ['status' => $status, 'message' => $message],
        $extra
    ), JSON_UNESCAPED_UNICODE);
    exit;
}

function check_upload_error(array $file, string $fieldName): void
{
    $errors = [
        UPLOAD_ERR_INI_SIZE   => 'El archivo supera upload_max_filesize en php.ini.',
        UPLOAD_ERR_FORM_SIZE  => 'El archivo supera MAX_FILE_SIZE del formulario.',
        UPLOAD_ERR_PARTIAL    => 'El archivo se subió de forma incompleta.',
        UPLOAD_ERR_NO_FILE    => 'No se recibió ningún archivo.',
        UPLOAD_ERR_NO_TMP_DIR => 'Falta la carpeta temporal en el servidor.',
        UPLOAD_ERR_CANT_WRITE => 'Error al escribir en disco.',
        UPLOAD_ERR_EXTENSION  => 'Una extensión de PHP bloqueó la subida.',
    ];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $msg = $errors[$file['error']] ?? 'Error desconocido.';
        respond(400, 'error', "[$fieldName] $msg");
    }
}