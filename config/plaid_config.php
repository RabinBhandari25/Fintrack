<?php

require_once __DIR__ . '/../vendor/autoload.php';


$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();
/**
 * Above two line are for loading enviroment variable
 */

$dotenv->required([
    'PLAID_CLIENT_ID',
    'PLAID_SECRET'
])->notEmpty();

return [
    'client_id' => $_ENV['PLAID_CLIENT_ID'],
    'secret' => $_ENV['PLAID_SECRET'],
    'base_url' => 'https://sandbox.plaid.com'
];
?>