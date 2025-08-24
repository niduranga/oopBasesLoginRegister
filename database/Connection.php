<?php
class Connection
{
    public string $host = "localhost";
    public string $username = "root";
    public string $password = "6f31D0c1";
    public string $database = "quiz-app";
    public mysqli $conn;
    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->database);
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }
}