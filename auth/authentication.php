<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
require "../controllers/AuthenticationController.php";
require "../validation/Validation.php";

use controllers\AuthenticationController;
use validation\Validation;

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $validation = new Validation();
    $auth = new AuthenticationController();
    $data = json_decode(file_get_contents("php://input"));

    if (!$data) {
        echo json_encode(["error" => "Invalid JSON"]);
        exit();
    }

    $action = $data->action;

    if ($action == "register") {

        $password = $validation->sanitize($auth->conn,$data->password);
        $confirm_password = $validation->sanitize($auth->conn, $data->confirmPassword);

        $result = $auth->confirmPassword($password, $confirm_password);

        if (!$result) {
            echo json_encode(["error" => "Invalid password"]);
            exit();
        }

        $checkExistUser = $auth->isUserExists($data->email);
        if ($checkExistUser) {
            echo json_encode(["error" => "Email already exists"]);
            exit();
        }

        $firstName = $validation->sanitize($auth->conn, $data->firstName);
        $lastName = $validation->sanitize($auth->conn, $data->lastName);
        $email = $validation->sanitize($auth->conn, $data->email);
        $password = $validation->sanitize($auth->conn, $data->password);
        $userId = $auth->generateUUIDv4();

        $registerUser = $auth->register($firstName, $lastName, $email, $password,$userId);

        if (!$registerUser) {
            echo json_encode(["error" => "Unknown error"]);
            exit();
        }

        echo json_encode(["message" => "Register successful"]);
    }
    
    if ($action == "login") {
        $email = $validation->sanitize($auth->conn, $data->email);
        $password = $validation->sanitize($auth->conn, $data->password);

        $checkExistUser = $auth->isUserExists($email);

        if (!$checkExistUser) {
            echo json_encode(["error" => "Email not found"]);
            exit();
        }

        $result = $auth->login($email, $password);

        echo json_encode(["message" => "Login successful", "userId" => $result]);
    }
}
