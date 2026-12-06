<?php
declare(strict_types=1);
header('Access-Control-Allow-Origin: https://mdrrmo-command-az1r.hatchable.site');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Cache-Control: private, no-store');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'GET') { http_response_code(405); exit; }
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(400); exit('Invalid incident ID.'); }
try {
    $databaseFile = dirname(__DIR__, 2) . '/src/database.php';
    if (!is_file($databaseFile)) throw new RuntimeException('Database helper unavailable.');
    require_once $databaseFile;
    $pdo = getDatabaseConnection();
    $stmt = $pdo->prepare('SELECT photo_data, photo_mime_type, photo_filename FROM public.emergency_incidents WHERE incident_id = :id AND photo_data IS NOT NULL');
    $stmt->execute([':id' => $id]);
    $photo = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$photo || $photo['photo_data'] === null) { http_response_code(404); exit('No photo attached.'); }
    $bytes = is_resource($photo['photo_data']) ? stream_get_contents($photo['photo_data']) : $photo['photo_data'];
    $mime = (string)($photo['photo_mime_type'] ?? 'application/octet-stream');
    if (!in_array($mime, ['image/jpeg','image/png','image/webp'], true)) { http_response_code(415); exit('Unsupported image type.'); }
    header('Content-Type: ' . $mime);
    header('Content-Length: ' . strlen($bytes));
    header('Content-Disposition: inline; filename="' . str_replace('"','',basename((string)$photo['photo_filename'])) . '"');
    echo $bytes;
} catch (Throwable $e) {
    error_log('MDRRMO photo endpoint error: ' . $e->getMessage());
    http_response_code(500);
    echo 'Unable to retrieve incident photo.';
}