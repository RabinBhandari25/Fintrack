<?php
require_once __DIR__ . '/../app/core/Session.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

Session::start();
$controller = new AuthController();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $controller->showRegister();

} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $controller->register();

} else {

    header('Allow: GET, POST');
    http_response_code(405);
    echo 'Method not allowed';
}



?>
