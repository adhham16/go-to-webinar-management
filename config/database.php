<?php
require_once __DIR__ . '/env.php';
class Database
{
    private $connection;
    private $host;
    private $db_name;
    private $username;
    private $password;

    public $conn;

    public function __construct(){
        $this->connection = $_ENV['DB_CONNECTION'];
        $this->host = $_ENV['DB_HOST'];
        $this->db_name = $_ENV['DB_DATABASE'];
        $this->username = $_ENV['DB_USERNAME'];
        $this->password = $_ENV['DB_PASSWORD'];
    }

    public function connect()
    {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "{$this->connection}:host={$this->host};dbname={$this->db_name};charset=utf8mb4",
                $this->username,
                $this->password
            );

            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        } catch (PDOException $e) {
            die("DB Connection failed: " . $e->getMessage());
        }

        return $this->conn;
    }
}
