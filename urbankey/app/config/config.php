<?php
class Database {
    private $host = "localhost";
    private $db_name = "urbankey_db";
    private $username = "root";
    private $password = "";
    private $charset = "utf8mb4";

    public function connect() {
        $dsn = "mysql:host=$this->host;dbname=$this->db_name;charset=$this->charset";

        try {
            return new PDO($dsn, $this->username, $this->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);
        } catch (PDOException $e) {
            die("DB ERROR: " . $e->getMessage());
        }
    }
}

