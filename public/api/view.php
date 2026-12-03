<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    header('Allow: GET, OPTIONS');
    echo json_encode(['success' => false, 'message' => 'Use GET to retrieve an incident.']);
    exit;
}

try {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'A valid incident ID is required.']);
        exit;
    }

    require_once dirname(__DIR__, 2) . '/src/database.php';
    $pdo = getDatabaseConnection();
    $stmt = $pdo->prepare("
        SELECT incident_id, emergency_type, description, persons_affected,
               latitude, longitude, gps_accuracy, status, reported_at,
               (photo_data IS NOT NULL) AS has_photo
        FROM public.emergency_incidents
        WHERE incident_id = :id
    ");
    $stmt->execute([':id' => $id]);
    $incident = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$incident) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Incident not found.']);
        exit;
    }

    $incident['incident_id'] = (int)$incident['incident_id'];
    $incident['persons_affected'] = (int)$incident['persons_affected'];
    foreach (['latitude', 'longitude', 'gps_accuracy'] as $field) {
        if ($incident[$field] !== null) $incident[$field] = (float)$incident[$field];
    }

    echo json_encode(['success' => true, 'data' => $incident], JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    error_log('MDRRMO incident view API error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Unable to retrieve this incident.']);
}
