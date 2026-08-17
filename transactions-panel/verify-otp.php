<?php

session_start();

error_reporting(E_ALL);
ini_set('display_errors',1);

if(empty($_SESSION['reset_email'])){

header("Location: forgot-password.php");

exit;

}

$config = require __DIR__.'/config/config.php';

$conn = new mysqli(

$config['DB_HOST'],
$config['DB_USER'],
$config['DB_PASSWORD'],
$config['DB_NAME']

);

if($conn->connect_error){

die(
"Database Error : ".
$conn->connect_error
);

}

$email = $_SESSION['reset_email'];

$msg='';

if(isset($_POST['otp'])){

$otp = trim($_POST['otp']);

if(empty($otp)){

$msg="Please Enter OTP";

}else{

$stmt = $conn->prepare(

"SELECT id,otp_expiry
FROM admin_users
WHERE email=?
AND otp_code=?
AND otp_expiry > NOW()
LIMIT 1"

);

$stmt->bind_param(

"ss",

$email,
$otp

);

$stmt->execute();

$res = $stmt->get_result();

if($res->num_rows > 0){

$user = $res->fetch_assoc();

$up = $conn->prepare(

"UPDATE admin_users
SET reset_verified=1
WHERE id=?"

);

$up->bind_param(

"i",

$user['id']

);

$up->execute();

header(

"Location:new-password.php"

);

exit;

}else{

$msg="Invalid or Expired OTP";

}

}

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width,initial-scale=1"
>

<title>

Verify OTP

</title>

<link rel="preconnect"
href="https://fonts.googleapis.com">

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<style>

*{
box-sizing:border-box;
margin:0;
padding:0;
}

body{

font-family:'Inter',sans-serif;

background:#f0f2f5;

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

.header{

background:
linear-gradient(
135deg,
#1a237e,
#1565c0
);

padding:35px;

text-align:center;

color:#fff;

}

.header h2{

margin-top:10px;

}

.body{

padding:30px;

}

.msg{

padding:12px;

margin-bottom:18px;

border-radius:8px;

background:#ffebee;

color:#c62828;

}

label{

display:block;

font-size:12px;

font-weight:600;

margin-bottom:8px;

color:#666;

text-transform:uppercase;

}

input{

width:100%;

padding:14px;

border:1px solid #ddd;

border-radius:8px;

margin-bottom:20px;

font-size:18px;

text-align:center;

letter-spacing:6px;

}

button{

width:100%;

padding:14px;

border:none;

background:#1e88e5;

color:#fff;

font-weight:600;

border-radius:8px;

cursor:pointer;

}

.info{

font-size:13px;

color:#777;

margin-bottom:20px;

}

</style>

</head>

<body>

<div class="card">

<div class="header">

<h2>

Verify OTP

</h2>

<p>

Enter the OTP sent to your email

</p>

</div>

<div class="body">

<?php if($msg){ ?>

<div class="msg">

<?= htmlspecialchars($msg) ?>

</div>

<?php } ?>

<div class="info">

OTP sent to:

<b>

<?= htmlspecialchars($email) ?>

</b>

</div>

<form method="POST">

<label>

Enter OTP

</label>

<input

type="text"

name="otp"

maxlength="6"

pattern="[0-9]{6}"

placeholder="000000"

required

>

<button type="submit">

Verify OTP

</button>

</form>

</div>

</div>

</body>

</html>