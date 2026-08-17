<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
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

// ── RATE LIMIT: must wait at least 60 seconds between resend requests ──
$rateStmt = $conn->prepare("
    SELECT dtxtid, otp_created_at 
    FROM tbl_member 
    WHERE (Email = ? OR Email1 = ? OR Email2 = ?)
    LIMIT 1
");

if (!$rateStmt) {
    echo json_encode(["status" => "error", "message" => "Query prepare failed."]);
    exit;
}

$rateStmt->bind_param("sss", $email, $email, $email);
$rateStmt->execute();
$rateResult = $rateStmt->get_result();

if ($rateResult->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "No account found with this email."]);
    exit;
}

$member = $rateResult->fetch_assoc();

// // Check if a recent OTP was sent less than 60 seconds ago
// if (!empty($member['otp_created_at'])) {
//     $lastSent    = new DateTime($member['otp_created_at']);
//     $now         = new DateTime();
//     $diffSeconds = $now->getTimestamp() - $lastSent->getTimestamp();

//     if ($diffSeconds < 60) {
//         $waitSeconds = 60 - $diffSeconds;
//         echo json_encode([
//             "status"  => "error",
//             "message" => "Please wait {$waitSeconds} second(s) before requesting a new OTP."
//         ]);
//         exit;
//     }
// }

$memberId = $member['dtxtid'];

// ── GENERATE NEW 6-DIGIT OTP ──
$otp = str_pad(random_int(0, 999999), 6, "0", STR_PAD_LEFT);

// ── STORE NEW OTP ──
$update = $conn->prepare("UPDATE tbl_member SET otp = ?, otp_created_at = NOW() WHERE dtxtid = ?");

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
    $mail->Subject = 'Your New OTP Code For RWITC Password Reset';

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
              <h1 style='margin:0;font-size:26px;font-weight:700;color:#eab308;'>New OTP Code</h1>
            </td>
          </tr>

          <!-- Body -->
          <tr>
            <td style='background:#ffffff;padding:40px;'>
              <p style='margin:0 0 16px;font-size:15px;color:#424242;line-height:1.6;'>Hello,</p>
              <p style='margin:0 0 28px;font-size:15px;color:#424242;line-height:1.6;'>
                Here is your new OTP for resetting your RWITC portal password.
                This code is valid for <strong>10 minutes</strong>. Any previously sent OTP is now invalid.
              </p>

              <!-- OTP Box -->
              <table width='100%' cellpadding='0' cellspacing='0' style='margin-bottom:28px;'>
                <tr>
                  <td align='center'>
                    <div style='display:inline-block;background:#fefce8;border:2px dashed #eab308;border-radius:12px;padding:24px 48px;text-align:center;'>
                      <p style='margin:0 0 6px;font-size:12px;color:#757575;letter-spacing:2px;text-transform:uppercase;'>Your New OTP Code</p>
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
                      ⚠️ &nbsp;If you did not request this OTP, please ignore this email. Do not share this code with anyone.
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

    $mail->AltBody = "Your new RWITC OTP Code is: {$otp}\n\nThis OTP is valid for 10 minutes.\n\nIf you did not request this, please ignore this email.";

    // Close session so it doesn't block
    session_write_close();

    // Send response immediately
    $response = json_encode([
        "status"  => "success",
        "message" => "A new OTP has been sent to {$email}."
    ]);

    header('Content-Length: ' . strlen($response));
    header('Connection: close');
    echo $response;

    // Flush to browser NOW
    if (ob_get_level()) ob_end_flush();
    flush();

    // Send email in background after response is sent
    ignore_user_abort(true);
    $mail->send();
} catch (Exception $e) {
    echo json_encode([
        "status"  => "error",
        "message" => "Email could not be sent. " . $mail->ErrorInfo
    ]);
}
