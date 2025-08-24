<?php

namespace controllers;
use Connection;
include "../database/Connection.php";
class AuthenticationController
{
    public \mysqli $conn;
    public function __construct()
    {
        $databaseConnection = new Connection();
        $this->conn = $databaseConnection->conn;
    }

    public function isUserExists($email): bool
    {
        $CheckQuery = "SELECT email FROM users WHERE email='$email' LIMIT 1";
        $result = $this->conn->query($CheckQuery);
        if ($result->num_rows > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function confirmPassword($password, $confirmPassword): bool
    {
        if ($password == $confirmPassword) {
            return true;
        }
        return false;
    }

    function generateUUIDv4(): string
    {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );
    }

    public function register($firstName, $lastName, $email, $password, $userId): bool
    {
        $stmt = $this->conn->prepare("INSERT INTO users (firstName, lastName, email, password,userId) VALUES (?, ?, ?, ?, ?)");
        if (!$stmt) {
            throw new \Exception("Prepare statement failed: " . $this->conn->error);
        }
        $stmt->bind_param("sssss", $firstName, $lastName, $email, $password, $userId);
        return $stmt->execute();
    }

    public function login($email, $password): string
    {
        $query = "SELECT email,password,userId FROM users WHERE email='$email' and password='$password' LIMIT 1";
        $result = $this->conn->query($query);

        if ($result->num_rows > 0) {
            $raw = $result->fetch_assoc();
            return $raw['userId'];
        } else {
            return false;
        }
    }
}