<?php

use PHPMailer\PHPMailer\PHPMailer;

require_once __DIR__ . '/../vendor/autoload.php';


class mailService{

    public static function send(
        string $email,
        string $subject,
        string $message
    ):void{
        $config = require __DIR__ . '/../config/mail_config.php';

        $mail = new PHPMailer(true);
        $mail->isSMTP();
        
        $mail->SMTPDebug = 3;
$mail->Debugoutput = 'html';

        $mail->Host = $config['host'];
        $mail->Port = $config['port'];

        $mail->SMTPAuth = true;

        $mail->Username = $config['username'];
        $mail->Password = $config['password'];

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        // enabling TLS/SSL for security


        $mail->setFrom(
            $config['username'],
            $config['from_name']
        );

        $mail->addAddress($email);

        $mail->isHTML(false);
        $mail->Subject = $subject;
        $mail->Body = $message;

        $mail->send();

    }


}
?>