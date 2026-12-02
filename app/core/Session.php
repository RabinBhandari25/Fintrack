<?php
require_once __DIR__ . '/../models/RememberTokens.php';

class Session
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        ini_set('session.use_strict_mode', '1');

        $isHttps = !empty($_SERVER['HTTPS'])
            && $_SERVER['HTTPS'] !== 'off';

        session_set_cookie_params([
            'lifetime' => 0,
            // lifetime 0 means that session will end as soon as the browers session is over
            'path' => '/',
            // meaming it is applied to the whole project
            'secure' => $isHttps,
            // it ensures that https is used instead if http 
            'httponly' => true,
            'samesite' => 'Lax'
        ]);

        session_start();    
    }

    public static function isLoggedIn(): bool{
        self::start();

        if (isset($_SESSION['user_id'])) {
            return true;
        }

        return self::restoreSession();
    }
    
    public static function requireLogin(): void{
        if (!self::isLoggedIn()) {
            header('Location: /Fintrack/public/login.php', true, 303);
            exit;
        }
    }


    /**
     * The functioin remeberMe()
     * will store the user_id and the token in a sql
     * later this method can be used to store other session information or general information
     * 
     * Then i will create a cookie
     */

    public static function rememberMe(int $user_id): void{
        $token = bin2hex(random_bytes(32));

        RememberTokens::create($user_id, $token);

        setcookie('remember_token', $token, [
            'expires' => time() + (30 * 24 * 60 * 60),
            'path' => '/',
            'secure' => !empty($_SERVER['HTTPS'])
                        && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
    }   

    public static function restoreSession(): bool{

        // self::start();
        // $token = $_COOKIE['remember_token'] ?? '';

        // if (!is_string($token) || $token === '') {
        //     return false;
        // }

        // $record = RememberTokens::find($token);
        // if (!$record) {
        //     return false;
        // }
        // session_regenerate_id(true);

        // $_SESSION = [
        //     'user_id' => (int) $record['user_id'],
        //     'csrf_token' => bin2hex(random_bytes(32))
        // ];

        // return true;
        header('Location: /Fintrack/app/view/forgot-password.php', true, 303);
        exit;

    }
}
