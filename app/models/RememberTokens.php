<?php

require_once __DIR__ . '/../core/Database.php';

class RememberTokens
{
    public static function create(
        int $user_id,
        string $token
    ): void
    {
        $pdo = Database::connect();

        $sql = "INSERT INTO remember_tokens
                (user_id, token_hash, expires_at, created_by)
                VALUES
                (:user_id, :token_hash,
                 UTC_TIMESTAMP() + INTERVAL 30 DAY,
                 :created_by)";

        $statement = $pdo->prepare($sql);

        $statement->execute([
            'user_id' => $user_id,
            'token_hash' => hash('sha256', $token),
            'created_by' => $user_id
        ]);
    }

    public static function find(string $token)
    {
        $pdo = Database::connect();

        $sql = "SELECT * FROM remember_tokens
                WHERE token_hash = :token_hash
                AND expires_at > UTC_TIMESTAMP()";

        $statement = $pdo->prepare($sql);

        $statement->execute([
            'token_hash' => hash('sha256', $token)
        ]);

        return $statement->fetch();
    }

    public static function delete(string $token): void
    {
        $pdo = Database::connect();

        $sql = "DELETE FROM remember_tokens
                WHERE token_hash = :token_hash";

        $statement = $pdo->prepare($sql);

        $statement->execute([
            'token_hash' => hash('sha256', $token)
        ]);
    }
}
