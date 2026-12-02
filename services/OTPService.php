<?php

require_once __DIR__ . '/mail.php';
class OTPService
{
    public static function generate(): string
    {
        return (string) random_int(100000, 999999);
    }

    public static function set_opt_attribute(){
        $otp = self::generate();
        $_SESSION['otp'] = $otp;
        $_SESSION['otp_expires_at'] = time() + 600;
        $_SESSION['otp_attempts'] = 0;
    }

    public static function send(): void {

        $email = $_SESSION["pending_email"];
        self::set_opt_attribute();
        $otp = $_SESSION["otp"];
        MailService::send(
            $email,
            'FinTrack - Email Verification',
            "Your verification code is: $otp\n"
            . "This OTP will expire in 10 min."
        );

    }

    public static function verify(string $enteredOtp){
        if (
            !isset($_SESSION['otp']) ||
            time() >= $_SESSION['otp_expires_at'] ||
            $_SESSION['otp_attempts'] >= 3
        ) {
            $_SESSION['otp_error_message'] ="OTP expired or invalid.";
            require_once __DIR__ . "/../app/view/verify.php";

        } elseif (
            is_string($enteredOtp) &&
            hash_equals($_SESSION['otp'], $enteredOtp)
        ) {
            unset(
                $_SESSION['otp'],
                $_SESSION['otp_expires_at'],
                $_SESSION['otp_attempts']
            );

            return true;
        } else {
            $_SESSION['otp_attempts']++;
            $_SESSION['otp_error_message'] ="Incorrect OTP!";
            require_once __DIR__ . "/../app/view/verify.php";


        }
    }
}

?>