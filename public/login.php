<?php

require_once __DIR__ . '/../app/core/Session.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

Session::start();


if (Session::isLoggedIn()) {
    /**
     * isLoggedIN() is the function inside the Session and will check the cookie
     * for validation
     */
    header('Location: /Fintrack/app/view/dashboard.php', true, 303);
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'GET'){
    header("location: /Fintrack/app/view/login.php", true, 303);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $controller = new AuthController();
    $controller->login();

}  else {
    http_response_code(405);
    header('Allow: GET, POST');
}
