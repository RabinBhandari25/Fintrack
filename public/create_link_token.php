<?php

require_once __DIR__ . '/../app/core/Session.php';
require_once __DIR__ . '/../app/controllers/PlaidController.php';

header('Content-Type: application/json');
header('Cache-Control: no-store');

Session::start();

if (!Session::isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Not authenticated']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$token = $_POST['csrf_token'] ?? '';
$expected = $_SESSION['csrf_token'] ?? '';

if (
    !is_string($token) ||
    $expected === '' ||
    !hash_equals($expected, $token)
) {
    http_response_code(403);
    echo json_encode(['error' => 'Invalid CSRF token']);
    exit;
}

try {
    $controller = new PlaidController();
    $controller->createLinkToken();

} catch (Throwable $e) {

    error_log('Unable to create Plaid link token.');

    http_response_code(500);

    echo json_encode([
        'error' => 'Unable to create link token'
    ]);
}


?>