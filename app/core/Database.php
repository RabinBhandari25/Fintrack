<?php

class Database
{
    public static function connect(): PDO
    // PDO means PHP Data Object
    // meaning it will return an object
    // and since it is static we can call the method with ot creating an object
    {
        $config = require __DIR__ . '/../../config/database.php';
        // the varibale holds the database config file located at the given path
        // NOTE:
        // database.php { samll "d" } is the config file
        // Database.php { big "d" } is the class file 


        $dsn = "mysql:host={$config['host']};"
        // mysql: tells we are using mysql 
            . "port={$config['port']};"
            . "dbname={$config['dbname']};"
            . "charset=utf8mb4";

        return new PDO(
            $dsn,
            $config['username'],
            $config['password'],
            [
                PDO::ATTR_ERRMODE =>
                    PDO::ERRMODE_EXCEPTION,

                PDO::ATTR_DEFAULT_FETCH_MODE =>
                    PDO::FETCH_ASSOC,

                PDO::ATTR_EMULATE_PREPARES =>
                    false
            ]
        );
    }
}
