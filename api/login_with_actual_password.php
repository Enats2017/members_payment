<?php
require_once("db_connection.php");
error_reporting(E_ALL);
ini_set('display_errors', 0);
session_start();

header('Content-Type: application/json');
$data = json_decode(file_get_contents("php://input"), true);

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $m_id = isset($data['membership_id']) ? strtoupper(trim($data['membership_id'])) : "";
    $password = isset($data['password']) ? trim($data['password']) : "";

    $membership_id = mysqli_real_escape_string($conn, $m_id);
    $user_password = mysqli_real_escape_string($conn, $password);

    if (!empty($membership_id) && !empty($user_password)) {

        $sql = "SELECT Membername, Surname, Membershipnumber 
                FROM tbl_member 
                WHERE UPPER(Membershipnumber) = '$membership_id' 
                AND password = '$user_password'";

        $result = mysqli_query($conn, $sql);

        if (!$result) {
            echo json_encode([
                'status'  => 'error',
                'message' => 'Query Failed: ' . mysqli_error($conn)
            ]);
            exit;
        }

        if (mysqli_num_rows($result) > 0) {
            $fetch = mysqli_fetch_assoc($result);

            $_SESSION['membership_id'] = $fetch['Membershipnumber'];
            $_SESSION['member_name']   = $fetch['Membername'] . ' ' . $fetch['Surname'];
            $_SESSION['logged_in']     = true;

            echo json_encode([
                'status'  => 'success',
                'message' => 'Login Successful'
            ]);
        } else {
            echo json_encode([
                'status'  => 'error',
                'message' => 'Invalid Membership Number or Password'
            ]);
        }

    } else {
        echo json_encode([
            'status'  => 'error',
            'message' => 'Please Enter Membership Number and Password'
        ]);
        exit;
    }
}    

