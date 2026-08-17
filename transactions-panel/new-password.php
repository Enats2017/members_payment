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

$type='error';

/* VERIFY RESET STATUS */

$check = $conn->prepare(

"SELECT id,reset_verified
FROM admin_users
WHERE email=?
LIMIT 1"

);

$check->bind_param(

"s",

$email

);

$check->execute();

$userData = $check->get_result()->fetch_assoc();

if(!$userData || $userData['reset_verified'] != 1){

header("Location: forgot-password.php");

exit;

}

if(isset($_POST['password'])){

$password = trim($_POST['password']);

$confirm = trim($_POST['confirm_password']);

if(

strlen($password) < 8

){

$msg =

"Password must be at least 8 characters.";

}elseif(

$password !== $confirm

){

$msg =

"Passwords do not match.";

}else{

$newPass = password_hash(

$password,

PASSWORD_DEFAULT

);

$stmt = $conn->prepare(

"UPDATE admin_users

SET password=?,

otp_code=NULL,

otp_expiry=NULL,

reset_verified=0

WHERE email=?"

);

$stmt->bind_param(

"ss",

$newPass,

$email

);

if($stmt->execute()){

session_destroy();

$type='success';

$msg=

"Password Changed Successfully";

header(

"refresh:3;url=login.php"

);

}else{

$msg=

"Unable To Update Password";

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

Create New Password

</title>

<link rel="preconnect"
href="https://fonts.googleapis.com">

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
}

body{

font-family:'Inter',sans-serif;

background:#f0f2f5;

display:flex;

justify-content:center;

align-items:center;

min-height:100vh;

padding:20px;

}

.card{

width:100%;

max-width:430px;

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

.body{

padding:30px;

}

.msg{

padding:12px;

border-radius:8px;

margin-bottom:20px;

font-size:14px;

}

.success{

background:#e8f5e9;

color:#2e7d32;

}

.error{

background:#ffebee;

color:#c62828;

}

label{

display:block;

font-size:12px;

font-weight:600;

margin-bottom:8px;

text-transform:uppercase;

color:#666;

}

input{

width:100%;

padding:14px;

border:1px solid #ddd;

border-radius:8px;

margin-bottom:18px;

}

button{

width:100%;

padding:14px;

border:none;

border-radius:8px;

background:#1e88e5;

color:white;

font-weight:600;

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

Create New Password

</h2>

<p>

Reset your account password

</p>

</div>

<div class="body">

<?php if($msg){ ?>

<div class="msg <?= $type ?>">

<?= htmlspecialchars($msg) ?>

</div>

<?php } ?>

<div class="info">

Account:

<b>

<?= htmlspecialchars($email) ?>

</b>

</div>

<form method="POST">

<label>

New Password

</label>

<input

type="password"

name="password"

required

>

<label>

Confirm Password

</label>

<input

type="password"

name="confirm_password"

required

>

<button type="submit">

Update Password

</button>

</form>

</div>

</div>

</body>

</html>