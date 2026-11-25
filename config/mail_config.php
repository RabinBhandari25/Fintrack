<?php

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');

$dotenv->load();

$dotenv->required('APP_PASSWORD')->notEmpty();

return [
    'host' => 'smtp.gmail.com',
    'port' => 587,
    'username' => 'rabinbhandari361@gmail.com',
    'password' => $_ENV['APP_PASSWORD'],
    'from_name' => 'FinTrack'
];

?>