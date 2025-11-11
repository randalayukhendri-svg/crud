<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

require_once __DIR__ . '/../src/UserController.php';

$method = $_SERVER['REQUEST_METHOD'];

// Ambil id dari query parameter (contoh: ?id=1)
$id = $_GET['id'] ?? null;

switch ($method) {
    case 'GET':
        if ($id) {
            UserController::getById($id);
        } else {
            UserController::getAll();
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        UserController::create($data);
        break;

    case 'PUT':
        // Ambil ID dari query string juga
        $id = $_GET['id'] ?? null;
        $data = json_decode(file_get_contents('php://input'), true);
        UserController::update($id, $data);
        break;

    case 'DELETE':
        // Ambil ID dari query string
        $id = $_GET['id'] ?? null;
        UserController::delete($id);
        break;

    default:
        http_response_code(405);
        echo json_encode(['message' => 'Method not allowed']);
}
