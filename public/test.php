<?php

require_once __DIR__ . '/../services/mail.php';

try {

    MailService::send(
        'rabinbhandari361@gmail.com',
        'FinTrack - Test Email',
        'Hello! Your FinTrack email service is working.'
    );

    echo "Email accepted by SMTP server!\n";

} catch (Throwable $e) {

    echo "Failed to send email.\n";
    echo $e->getMessage() . "\n";
}