<?php

class Database
{
    private $host = 'localhost';
    private $dbName = 'salon_lepote';
    private $username = 'root';
    private $password = '';

    public function getConnection()
    {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbName};charset=utf8mb4";
            $conn = new PDO($dsn, $this->username, $this->password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            return $conn;
        } catch (PDOException $e) {
            die('Greška pri povezivanju sa bazom: ' . $e->getMessage());
        }
    }
}
