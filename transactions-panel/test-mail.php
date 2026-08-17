<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

$config = require __DIR__.'/config/config.php';

require '/var/www/html/rwitc_erp/system/library/PHPMailer/PHPMailer.php';
require '/var/www/html/rwitc_erp/system/library/PHPMailer/SMTP.php';
require '/var/www/html/rwitc_erp/system/library/PHPMailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try{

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

$mail->addAddress(
'rithiksahani898@gmail.com'
);

$mail->isHTML(true);

$mail->Subject = "SMTP Test";

$mail->Body = "

<h2>SMTP Working</h2>

<p>This email confirms SMTP setup.</p>

";

$mail->send();

echo "Mail Sent Successfully";

}catch(Exception $e){

echo "SMTP ERROR : ";

echo $mail->ErrorInfo;

}