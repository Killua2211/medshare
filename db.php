<?php
class Database
{
        private $host = 'localhost';
        private $user = 'root';
        private $pass = '';
        private $dbname = 'medshare_db';
        public $conn;

        public function __construct()
        {
                try {
                        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);

                        if ($this->conn->connect_error) {
                                throw new Exception("Connection failed: " . $this->conn->connect_error);
                        }

                        $this->conn->set_charset("utf8mb4");
                } catch (Exception $e) {
                        error_log("Database error: " . $e->getMessage());
                        die('Database connection failed. Please try again later.');
                }
        }
}

// Create database instance
$database = new Database();
$conn = $database->conn;
