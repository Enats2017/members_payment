<?php
require_once("db_connection.php");
error_reporting(E_ALL);
ini_set('display_errors', 0);
session_start();


header('Content-Type: application/json');
$data = json_decode(file_get_contents("php://input"), true);


if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $m_id = isset($data['membership_id']) ? strtoupper($data['membership_id']) : "";
    $password = isset($data['password']) ? strtoupper($data['password']) : "";
    $membership_id = mysqli_real_escape_string($conn, $m_id);
    $user_password = mysqli_real_escape_string($conn, $password);

    if (!empty($membership_id) && !empty($user_password)) {

        $fetch = null;
        $membership_sql = "SELECT Membername, Middlename, Surname, dtxtid, Membershipnumber FROM tbl_member WHERE UPPER(Membershipnumber) ='$membership_id' AND UPPER(Membershipnumber) ='$user_password'";
        $m_id_query_exec = mysqli_query($conn, $membership_sql);

        if (!$m_id_query_exec) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Query Failed: ' . mysqli_error($conn)
            ]);
            exit;
        }

        if (mysqli_num_rows($m_id_query_exec) > 0) {
            $fetch = mysqli_fetch_assoc($m_id_query_exec);

            $_SESSION['membership_id'] = $fetch['Membershipnumber'];
            $_SESSION['member_name'] = $fetch['Membername'];
            $_SESSION['logged_in'] = true;

            echo json_encode([
                'status' => 'success',
                'message' => 'Login Successfull',
                // 'data' => $fetch
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'No Data Found'
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Please Enter Membership Number'
        ]);
        exit;
    }
}
