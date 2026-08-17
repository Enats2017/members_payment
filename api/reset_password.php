<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
session_start();

header('Content-Type: application/json');

require_once('db_connection.php');

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Connection error. Please try again."]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

// ── VALIDATE INPUT ──
if (
    !isset($data['membership_id']) || empty(trim($data['membership_id'])) ||
    !isset($data['token'])         || empty(trim($data['token']))         ||
    !isset($data['password'])      || empty(trim($data['password']))
) {
    echo json_encode(["status" => "error", "message" => "All fields are required."]);
    exit;
}

$email    = trim($data['membership_id']);
$token    = trim($data['token']);
$password = $data['password'];

// ── VALIDATE EMAIL ──
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["status" => "error", "message" => "Invalid email format."]);
    exit;
}

// ── VALIDATE PASSWORD LENGTH ──
if (strlen($password) < 8) {
    echo json_encode(["status" => "error", "message" => "Password must be at least 8 characters."]);
    exit;
}

// ── VERIFY SESSION EXISTS ──
if (
    empty($_SESSION['fp_reset_token'])   ||
    empty($_SESSION['fp_member_id'])     ||
    empty($_SESSION['fp_token_created'])
) {
    echo json_encode(["status" => "error", "message" => "Session expired. Please restart the password reset process."]);
    exit;
}

// ── TOKEN EXPIRY: 15 minutes ──
$tokenAge = time() - $_SESSION['fp_token_created'];
if ($tokenAge > 900) {
    session_unset();
    session_destroy();
    echo json_encode(["status" => "error", "message" => "Reset session has expired. Please start over."]);
    exit;
}

// ── CONSTANT-TIME TOKEN COMPARISON ──
if (!hash_equals($_SESSION['fp_reset_token'], $token)) {
    echo json_encode(["status" => "error", "message" => "Invalid reset token. Please start over."]);
    exit;
}

$memberId = (int) $_SESSION['fp_member_id'];

// ── CONFIRM MEMBER STILL EXISTS AND EMAIL MATCHES ──
$check = $conn->prepare("
    SELECT dtxtid 
    FROM tbl_member 
    WHERE dtxtid = ? 
    AND (Email = ? OR Email1 = ? OR Email2 = ?)
    LIMIT 1
");

if (!$check) {
    echo json_encode(["status" => "error", "message" => "Query prepare failed."]);
    exit;
}

$check->bind_param("isss", $memberId, $email, $email, $email);
$check->execute();
$checkRes = $check->get_result();

if ($checkRes->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Account verification failed."]);
    exit;
}

// ── HASH THE NEW PASSWORD ──
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

// ── UPDATE password + update_password FLAG ──
$update = $conn->prepare("
    UPDATE tbl_member 
    SET password        = ?,
        update_password = 1
    WHERE dtxtid = ?
");

if (!$update) {
    echo json_encode(["status" => "error", "message" => "Update prepare failed."]);
    exit;
}

$update->bind_param("si", $hashedPassword, $memberId);
$update->execute();

if ($update->affected_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Failed to update password. Please try again."]);
    exit;
}

// ── CLEAR SESSION ──
session_unset();
session_destroy();

echo json_encode([
    "status"  => "success",
    "message" => "Password has been reset successfully."
]);