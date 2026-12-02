<?php

require_once __DIR__ . '/../app/core/Session.php';

Session::start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$token = $_POST['csrf_token'] ?? '';

if (
    !is_string($token) ||
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $token)
) {
    http_response_code(400);
    exit('Invalid request.');
}

// Delete remember me token from database
$rememberToken = $_COOKIE['remember_token'] ?? '';

if (is_string($rememberToken) && $rememberToken !== '') {
    RememberTokens::delete($rememberToken);
}

// Delete remember me cookie
setcookie('remember_token', '', [
    'expires' => time() - 3600,
    'path' => '/Fintrack/'
]);

// Delete session cookie
$params = session_get_cookie_params();

setcookie(
    session_name(),
    '',
    time() - 3600,
    $params['path'],
    $params['domain'],
    $params['secure'],
    $params['httponly']
);

// Destroy session
$_SESSION = [];
session_destroy();

header('Location: /Fintrack/public/login.php', true, 303);
exit;

?>