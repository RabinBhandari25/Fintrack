<?php
require_once __DIR__ . "/../services/OTPService.php";
require_once __DIR__ . "/../app/core/Session.php";


Session::start();
$controller = new OTPService();

if($_SERVER["REQUEST_METHOD"] === "GET" ){

    OTPService::send();
    header('Location: /Fintrack/app/view/verify.php', true, 303);
    exit;
}
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $opt = $_POST["entered_otp"];
    //echo $opt;
    OTPService::verify($opt);
}
?>