<?php 

require_once __DIR__ . "/../core/Database.php";

class Users{

    // coonstructor for the class
    public static function create(
        string $first_name,
        string $last_name,
        string $email,
        string $password_hash
    ): int 
    {
        $pdo = Database::connect();
        // an object of our Database class that is responsible to connect with our database

        /***
         * we have two way to execute sql command
         * query(sql_command)
         * prepare(sql_command) + execute() 
         * 
         * query() will directly execute sql command
         *         so any sql injection will also be executed as a sql command
         *
         * with prepare() + exeute() and placeholder
         *         we can first prepare the sql command with placeholder value
         *         and execute the command with the acutail value
         *         doing so any sql injetion will be treated as a string value
         * 
         * 
         * 
         */
        $sql_query = "INSERT INTO users
                        (first_name, last_name, email, password_hash)
                        VALUES
                        (:first_name, :last_name, :email, :password_hash)";
        // :first_name is a placeholer
        
        $statement = $pdo -> prepare($sql_query);
        $statement -> execute([
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'password_hash' => $password_hash
        ]);

        return (int) $pdo->lastInsertID();

    }

    public static function findByEmail(string $email){

        $pdo = Database::connect();
        $sql = "SELECT * FROM users WHERE email = :email";
        $statement = $pdo->prepare($sql);   
        $statement->execute([
            'email' => $email
        ]);
    
        return $statement->fetch();
    }
}
?>