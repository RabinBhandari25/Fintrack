<?php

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
}