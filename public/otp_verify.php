<?php
require_once __DIR__ . "/../services/OTPService.php";
require_once __DIR__ . "/../app/core/Session.php";
require_once __DIR__ . "/../app/core/Database.php";


Session::start();
$controller = new OTPService();

    if (empty($_SESSION['pending_user_id'])) {
        header('Location: /Fintrack/public/register.php');
        exit;
    }

if($_SERVER["REQUEST_METHOD"] === "GET" ){

    OTPService::send();
    header('Location: /Fintrack/app/view/verify.php', true, 303);
    exit;
}
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $opt = $_POST["entered_otp"];
    //echo $opt;
    if(OTPService::verify($opt)){
        session_regenerate_id(true);

        $_SESSION['user_id'] = $_SESSION['pending_user_id'];

        unset($_SESSION['pending_user_id']);
        unset($_SESSION['pending_email']);


        $pdo = Database::connect();

        $query = "UPDATE users
                SET email_verified_at = NOW()
                WHERE user_id = :user_id";

        $stmt = $pdo->prepare($query);

        $stmt->execute([
            'user_id' => $_SESSION['user_id']
        ]);

        header('Location: /Fintrack/app/view/dashboard.php', true, 303);
        exit;

    }else{
        echo "error";
    }
}
?>