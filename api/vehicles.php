<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');
require_once __DIR__ . '/db.php';
try {
    $pdo = etts_db();
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $stmt = $pdo->query('SELECT id, registration, vehicle_type, driver_name, status, last_latitude, last_longitude, last_location, last_seen FROM vehicles ORDER BY id DESC');
        echo json_encode(['success' => true, 'data' => $stmt->fetchAll()], JSON_THROW_ON_ERROR);
        exit;
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true, 512, JSON_THROW_ON_ERROR);
        $registration = strtoupper(trim((string)($input['registration'] ?? '')));
        $type = trim((string)($input['vehicle_type'] ?? 'Car'));
        $driver = trim((string)($input['driver_name'] ?? ''));
        if ($registration === '' || strlen($registration) > 30) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'A valid vehicle registration is required.']);
            exit;
        }
        $stmt = $pdo->prepare('INSERT INTO vehicles (registration, vehicle_type, driver_name, status) VALUES (:registration, :type, :driver, "Parked")');
        $stmt->execute(['registration' => $registration, 'type' => $type, 'driver' => $driver]);
        http_response_code(201);
        echo json_encode(['success' => true, 'id' => (int)$pdo->lastInsertId()]);
        exit;
    }
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
} catch (Throwable $e) {
    error_log('ETTS vehicles API: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error. Check database configuration.']);
}
