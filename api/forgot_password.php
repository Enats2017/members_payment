<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

header('Content-Type: application/json');

require_once('db_connection.php');

require_once 'C:\Users\LENOVO\Downloads\PHPMailer-master\src\PHPMailer.php';
require_once 'C:\Users\LENOVO\Downloads\PHPMailer-master\src\SMTP.php';
require_once 'C:\Users\LENOVO\Downloads\PHPMailer-master\src\Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Connection error. Please try again."]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['membership_id']) || empty(trim($data['membership_id']))) {
    echo json_encode(["status" => "error", "message" => "Email is required."]);
    exit;
}

$email = trim($data['membership_id']);

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["status" => "error", "message" => "Invalid email format."]);
    exit;
}

// ── RATE LIMIT: max 3 OTP requests per 10 minutes ──
$rateCheck = $conn->prepare("
    SELECT otp_created_at 
    FROM tbl_member 
    WHERE (Email = ? OR Email1 = ? OR Email2 = ?)
    AND otp_created_at IS NOT NULL 
    AND otp_created_at > DATE_SUB(NOW(), INTERVAL 10 MINUTE)
");
$rateCheck->bind_param("sss", $email, $email, $email);
$rateCheck->execute();
$rateResult = $rateCheck->get_result();

// ── FIND MEMBER ──
$stmt = $conn->prepare("
    SELECT dtxtid, Email, Email1, Email2 
    FROM tbl_member 
    WHERE (Email = ? OR Email1 = ? OR Email2 = ?)
");

if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "Query prepare failed."]);
    exit;
}

$stmt->bind_param("sss", $email, $email, $email);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "No account found with this email. Please register first."]);
    exit;
}

$member = $res->fetch_assoc();
$memberId = $member['dtxtid'];

// ── GENERATE 6-DIGIT OTP ──
$otp = str_pad(random_int(0, 999999), 6, "0", STR_PAD_LEFT);

// ── STORE OTP + TIMESTAMP (valid for 10 min) ──
$update = $conn->prepare("
    UPDATE tbl_member 
    SET otp = ?, otp_created_at = NOW() 
    WHERE dtxtid = ?
");

if (!$update) {
    echo json_encode(["status" => "error", "message" => "Update prepare failed."]);
    exit;
}

$update->bind_param("si", $otp, $memberId);
$update->execute();

if ($update->affected_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Failed to save OTP. Please try again."]);
    exit;
}

// ── SEND EMAIL ──
$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'rithiksahani1000@gmail.com';
    $mail->Password   = 'ymbwaufoxjaqupvv';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('rithiksahani1000@gmail.com', 'RWITC Portal');
    $mail->addAddress($email);
    $mail->isHTML(true);
    $mail->Subject = 'Your OTP Code for Password Reset';

    $year = date('Y');

    $mail->Body = "
<!DOCTYPE html>
<html>
<head>
<meta charset='UTF-8'>
<meta name='viewport' content='width=device-width,initial-scale=1'>
</head>
<body style='margin:0;padding:0;background:#f4f6f9;font-family:Arial,sans-serif;'>
  <table width='100%' cellpadding='0' cellspacing='0' style='background:#f4f6f9;padding:40px 0;'>
    <tr>
      <td align='center'>
        <table width='600' cellpadding='0' cellspacing='0' style='max-width:600px;width:100%;'>

          <!-- Header -->
          <tr>
            <td style='background:linear-gradient(135deg,#0f172a,#1e293b);border-radius:12px 12px 0 0;padding:36px 40px;text-align:center;'>
              <p style='margin:0 0 6px;font-size:13px;color:rgba(255,255,255,0.7);letter-spacing:2px;text-transform:uppercase;'>RWITC Member Portal</p>
              <h1 style='margin:0;font-size:26px;font-weight:700;color:#eab308;'>Password Reset OTP</h1>
            </td>
          </tr>

          <!-- Body -->
          <tr>
            <td style='background:#ffffff;padding:40px;'>
              <p style='margin:0 0 16px;font-size:15px;color:#424242;line-height:1.6;'>Hello,</p>
              <p style='margin:0 0 28px;font-size:15px;color:#424242;line-height:1.6;'>
                We received a request to reset your RWITC portal password. Use the OTP below to proceed.
                This code is valid for <strong>10 minutes</strong>.
              </p>

              <!-- OTP Box -->
              <table width='100%' cellpadding='0' cellspacing='0' style='margin-bottom:28px;'>
                <tr>
                  <td align='center'>
                    <div style='display:inline-block;background:#fefce8;border:2px dashed #eab308;border-radius:12px;padding:24px 48px;text-align:center;'>
                      <p style='margin:0 0 6px;font-size:12px;color:#757575;letter-spacing:2px;text-transform:uppercase;'>Your OTP Code</p>
                      <p style='margin:0;font-size:42px;font-weight:700;letter-spacing:10px;color:#0f172a;'>{$otp}</p>
                      <p style='margin:8px 0 0;font-size:12px;color:#92400e;'>⏱ Expires in 10 minutes</p>
                    </div>
                  </td>
                </tr>
              </table>

              <!-- Warning -->
              <table width='100%' cellpadding='0' cellspacing='0' style='margin-bottom:28px;'>
                <tr>
                  <td style='background:#fff8e1;border-left:4px solid #ffa000;border-radius:0 8px 8px 0;padding:14px 16px;'>
                    <p style='margin:0;font-size:13px;color:#5d4037;line-height:1.5;'>
                      ⚠️ &nbsp;If you did not request this OTP, please ignore this email and your password will remain unchanged.
                      Do not share this code with anyone.
                    </p>
                  </td>
                </tr>
              </table>

              <p style='margin:0;font-size:14px;color:#9e9e9e;line-height:1.6;'>
                This is an automated message. Please do not reply to this email.
              </p>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style='background:#f9f9f9;border-top:1px solid #eeeeee;border-radius:0 0 12px 12px;padding:20px 40px;text-align:center;'>
              <p style='margin:0;font-size:12px;color:#bdbdbd;'>
                &copy; {$year} Royal Western India Turf Club, Ltd. All rights reserved.
              </p>
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>
</body>
</html>";

    $mail->AltBody = "Your RWITC OTP Code is: {$otp}\n\nThis OTP is valid for 10 minutes.\n\nIf you did not request this, please ignore this email.";

    $mail->send();

    // Store member email in session for next steps
    $_SESSION['fp_email']     = $email;
    $_SESSION['fp_member_id'] = $memberId;

    echo json_encode([
        "status"  => "success",
        "message" => "OTP sent successfully to {$email}"
    ]);

} catch (Exception $e) {
    echo json_encode([
        "status"  => "error",
        "message" => "Email could not be sent. " . $mail->ErrorInfo
    ]);
}