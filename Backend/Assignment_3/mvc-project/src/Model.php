<?php

namespace Abdullah\Mvc;

use PDO;
use PDOException;

class Model
{
    protected PDO $connection;
    protected string $tableName;

    public function __construct()
    {
        $host = 'localhost';
        $dbName = 'mvc_assignment';
        $user = 'root';
        $pass = '';

        try {
            $this->connection = new PDO(
                "mysql:host={$host};dbname={$dbName};charset=utf8mb4",
                $user,
                $pass,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            // Never leak raw DB credentials/errors to the end user in production,
            // but for a learning assignment we surface a clear message.
            die('Database connection failed: ' . $e->getMessage());
        }
    }
}
