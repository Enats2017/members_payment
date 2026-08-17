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
    !isset($data['otp'])           || empty(trim($data['otp']))
) {
    echo json_encode(["status" => "error", "message" => "Email and OTP are required."]);
    exit;
}

$email = trim($data['membership_id']);
$otp   = trim($data['otp']);

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["status" => "error", "message" => "Invalid email format."]);
    exit;
}

if (!preg_match('/^\d{6}$/', $otp)) {
    echo json_encode(["status" => "error", "message" => "OTP must be a 6-digit number."]);
    exit;
}

// ── FETCH OTP RECORD ──
$stmt = $conn->prepare("
    SELECT dtxtid, otp, otp_created_at 
    FROM tbl_member 
    WHERE (Email = ? OR Email1 = ? OR Email2 = ?)
    LIMIT 1
");

if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "Query prepare failed."]);
    exit;
}

$stmt->bind_param("sss", $email, $email, $email);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "No account found with this email."]);
    exit;
}

$member = $res->fetch_assoc();

// ── CHECK OTP EXISTS ──
if (empty($member['otp']) || empty($member['otp_created_at'])) {
    echo json_encode(["status" => "error", "message" => "No OTP was requested. Please go back and request a new one."]);
    exit;
}

// ── CHECK EXPIRY (10 minutes) ──
$otpCreatedAt = new DateTime($member['otp_created_at'], new DateTimeZone('Asia/Kolkata'));
$now          = new DateTime('now', new DateTimeZone('Asia/Kolkata'));
$diffSeconds  = ($now->getTimestamp() - $otpCreatedAt->getTimestamp());

if ($diffSeconds > 60) { // 600 seconds = 10 minutes
    // Clear expired OTP from DB
    $clear = $conn->prepare("UPDATE tbl_member SET otp = NULL, otp_created_at = NULL WHERE dtxtid = ?");
    $clear->bind_param("i", $member['dtxtid']);
    $clear->execute();

    echo json_encode(["status" => "error", "message" => "OTP has expired. Please request a new one."]);
    exit;
}

// ── VERIFY OTP (constant-time comparison) ──
if (!hash_equals($member['otp'], $otp)) {
    echo json_encode(["status" => "error", "message" => "Incorrect OTP. Please try again."]);
    exit;
}

// ── OTP VALID — generate a secure reset token ──
$resetToken = bin2hex(random_bytes(32)); // 64-char hex token

// Store reset token in session (do NOT expose it to client for extra security)
// Alternatively you can return it and validate on reset step
$_SESSION['fp_reset_token']   = $resetToken;
$_SESSION['fp_member_id']     = $member['dtxtid'];
$_SESSION['fp_token_created'] = time();

// Clear OTP from DB so it can't be reused
$clearOtp = $conn->prepare("UPDATE tbl_member SET otp = NULL, otp_created_at = NULL WHERE dtxtid = ?");
$clearOtp->bind_param("i", $member['dtxtid']);
$clearOtp->execute();

echo json_encode([
    "status"      => "success",
    "message"     => "OTP verified successfully.",
    "reset_token" => $resetToken  // Returned to JS so it can be sent in the next step
]);