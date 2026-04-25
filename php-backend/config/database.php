<?php
/**
 * ============================================================
 * FILE: database.php (Backend)
 * PURPOSE: MySQL Database Connection via PDO
 * ============================================================
 * 
 * Provides a reusable Database class that establishes a PDO
 * connection to the 'orangeshop_db' MySQL database running
 * on XAMPP. Uses UTF-8 encoding and exception error mode.
 * 
 * USAGE:
 *   $database = new Database();
 *   $db = $database->getConnection();
 * 
 * NOTE: Credentials are hardcoded for local development.
 *       For production, use environment variables.
 */

class Database {
    private $host = "localhost";
    private $db_name = "orangeshop_db";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }

        return $this->conn;
    }
}
?>
