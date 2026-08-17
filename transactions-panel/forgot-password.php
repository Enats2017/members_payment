<?php

session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

$config = require __DIR__ . '/config/config.php';

/* DATABASE CONNECTION */

$conn = new mysqli(
    $config['DB_HOST'],
    $config['DB_USER'],
    $config['DB_PASSWORD'],
    $config['DB_NAME']
);

if ($conn->connect_error) {
    die("Database Connection Failed : " . $conn->connect_error);
}

/* PHPMailer */

require_once '/var/www/html/rwitc_erp/system/library/PHPMailer/PHPMailer.php';
require_once '/var/www/html/rwitc_erp/system/library/PHPMailer/SMTP.php';
require_once '/var/www/html/rwitc_erp/system/library/PHPMailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
    die("PHPMailer Not Loaded");
}

$msg = '';

/* FORM SUBMIT */

if (isset($_POST['email'])) {

    $email = trim($_POST['email']);

    if (empty($email)) {

        $msg = "Email is required.";

    } else {

        $stmt = $conn->prepare("
            SELECT id,email
            FROM admin_users
            WHERE email = ?
            AND status = 1
            LIMIT 1
        ");

        $stmt->bind_param("s", $email);

        $stmt->execute();

        $res = $stmt->get_result();

        if ($res->num_rows > 0) {

            $user = $res->fetch_assoc();

            /* GENERATE OTP */

            $otp = random_int(100000, 999999);

            $expiry = date(
                "Y-m-d H:i:s",
                strtotime("+10 minutes")
            );

            /* SAVE OTP */

            $update = $conn->prepare("
                UPDATE admin_users
                SET otp_code = ?,
                    otp_expiry = ?,
                    reset_verified = 0
                WHERE id = ?
            ");

            $update->bind_param(
                "ssi",
                $otp,
                $expiry,
                $user['id']
            );

            if ($update->execute()) {

                try {

                    $mail = new PHPMailer(true);

                    $mail->isSMTP();

                    $mail->Host = $config['SMTP_HOST'];

                    $mail->SMTPAuth = true;

                    $mail->Username = $config['SMTP_USER'];

                    $mail->Password = $config['SMTP_PASS'];

                    $mail->SMTPSecure = 'tls';

                    $mail->Port = $config['SMTP_PORT'];

                    $mail->setFrom(
                        $config['SMTP_FROM'],
                        $config['SMTP_NAME']
                    );

                    $mail->addAddress($email);

                    $mail->isHTML(true);

                    $mail->Subject = "Password Reset OTP";

                    $mail->Body = "

                    <div style='font-family:Arial,sans-serif;padding:20px;'>

                        <h2 style='color:#1565c0;'>
                            Password Reset Request
                        </h2>

                        <p>
                            Your OTP for password reset is:
                        </p>

                        <h1 style='letter-spacing:4px;color:#1e88e5;'>
                            $otp
                        </h1>

                        <p>
                            This OTP is valid for 10 minutes.
                        </p>

                    </div>

                    ";

                    $mail->send();

                    $_SESSION['reset_email'] = $email;

                    $msg = "OTP Sent Successfully";

                    header("refresh:2;url=verify-otp.php");

                } catch (Exception $e) {

                    $msg = "SMTP Error : " . $mail->ErrorInfo;

                }

            } else {

                $msg = "Database Update Failed";

            }

        } else {

            $msg = "Email Not Found";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Forgot Password</title>

<link rel="preconnect" href="https://fonts.googleapis.com">

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*,*::before,*::after{
box-sizing:border-box;
margin:0;
padding:0;
}

:root{

--blue:#1565c0;
--blue-dark:#1a237e;
--btn:#1e88e5;
--bg:#f0f2f5;
--white:#fff;
--border:#e3e3e3;
--text:#212121;
--muted:#757575;
--radius:10px;

}

body{

font-family:'Inter',sans-serif;
background:var(--bg);

min-height:100vh;

display:flex;
justify-content:center;
align-items:center;

padding:20px;

}

.card{

width:100%;
max-width:420px;

background:#fff;

border-radius:14px;

overflow:hidden;

box-shadow:
0 6px 30px rgba(0,0,0,.12);

}

.card-header{

background:
linear-gradient(
135deg,
var(--blue-dark),
var(--blue)
);

padding:35px 30px;

text-align:center;

}

.icon{

width:58px;
height:58px;

margin:auto auto 15px;

background:rgba(255,255,255,.15);

border-radius:50%;

display:flex;
align-items:center;
justify-content:center;

font-size:26px;
color:#fff;

}

.card-header h2{

color:#fff;
font-size:26px;
font-weight:700;
margin-bottom:6px;

}

.card-header p{

color:rgba(255,255,255,.8);
font-size:14px;

}

.card-body{

padding:30px;

}

.msg{

padding:12px 14px;

margin-bottom:18px;

border-radius:8px;

font-size:14px;

}

.success{

background:#e8f5e9;
color:#2e7d32;
border:1px solid #c8e6c9;

}

.error{

background:#ffebee;
color:#c62828;
border:1px solid #ffcdd2;

}

label{

display:block;

font-size:12px;

font-weight:600;

letter-spacing:.5px;

margin-bottom:8px;

text-transform:uppercase;

color:var(--muted);

}

input{

width:100%;

padding:14px;

border:1.5px solid var(--border);

border-radius:8px;

font-size:14px;

outline:none;

transition:.2s;

margin-bottom:20px;

}

input:focus{

border-color:var(--btn);

box-shadow:
0 0 0 4px rgba(30,136,229,.12);

}

button{

width:100%;

border:none;

padding:14px;

background:var(--btn);

color:#fff;

font-size:15px;

font-weight:600;

border-radius:8px;

cursor:pointer;

transition:.2s;

}

button:hover{

background:var(--blue);

}

.back{

display:block;

text-align:center;

margin-top:18px;

font-size:14px;

text-decoration:none;

color:var(--blue);

}

.back:hover{

text-decoration:underline;

}

@media(max-width:480px){

.card-header{

padding:28px 20px;

}

.card-body{

padding:22px;

}

.card-header h2{

font-size:22px;

}

}

</style>

</head>

<body>

<div class="card">

<div class="card-header">

<div class="icon">

🔐

</div>

<h2>

Forgot Password

</h2>

<p>

Enter your registered email address

</p>

</div>

<div class="card-body">

<?php if($msg){ ?>

<div class="msg <?= strpos($msg,'Successfully') !== false ? 'success' : 'error'; ?>">

<?= htmlspecialchars($msg) ?>

</div>

<?php } ?>

<form method="POST">

<label>

Email Address

</label>

<input
type="email"
name="email"
placeholder="Enter your email"
required
>

<button type="submit">

Send OTP

</button>

</form>

<a
href="login.php"
class="back"
>

← Back to Login

</a>

</div>

</div>

</body>

</html>