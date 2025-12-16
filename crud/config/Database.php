<?php
class Database {
    private $host = "localhost:8889"; // IMPORTANT sur MAMP
    private $dbname = "boutique_pdo";
    private $username = "root";
    private $password = "root";
    private $conn = null;

    public function getConnection() {
        if ($this->conn === null) {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8";
            $option = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ];
            $this->conn = new PDO($dsn, $this->username, $this->password, $option);
        }
        return $this->conn;
    }
}
