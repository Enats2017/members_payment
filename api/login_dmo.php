<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
session_start();

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $m_id = isset($data['membership_id']) ? strtoupper($data['membership_id']) : "";
    $password = isset($data['password']) ? strtoupper($data['password']) : "";

    if (!empty($m_id) && !empty($password)) {

        $valid_membership_id = "A-128759";
        $valid_password = "A-128759";

        if ($m_id === $valid_membership_id && $password === $valid_password) {

            $_SESSION['membership_id'] = $valid_membership_id;
            $_SESSION['member_name'] = "Test User";
            $_SESSION['logged_in'] = true;

            echo json_encode([
                'status' => 'success',
                'message' => 'Login Successfull'
            ]);

        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid Credentials'
            ]);
        }

    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Please Enter Membership Number & Password'
        ]);
    }
}