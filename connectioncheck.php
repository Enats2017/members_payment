<?php
$conn = mysqli_connect("192.168.0.75", "root", "rwitc", "db_cms");

if (!$conn) {
    echo "Connection Error No: " . mysqli_connect_errno() . "<br>";
    echo "Connection Error: " . mysqli_connect_error();
    exit;
}

echo "DB Connected";
?>
