<?php

class DatabaseService
{
    private static $instance = null;
    private $pdo;

    private function __construct()
    {
        $host = config('database.host');
        $dbname = config('database.dbname');
        $username = config('database.username');
        $password = config('database.password');

        $dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";

        $this->pdo = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
    }

    public static function getInstance(): DatabaseService
    {
        if (!self::$instance) {
            self::$instance = new DatabaseService();
        }
        return self::$instance;
    }

    public function getPDO()
    {
        return $this->pdo;
    }

    public function query($sql, $params = [])
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}
