<?php

$username  = "root";
$password  = "rwitc";
$server_name = "192.168.0.75";
// $db_name  = "db_cms_payment";
$db_name  = "db_cms";

$conn = mysqli_connect($server_name, $username, $password, $db_name);

if (!$conn) {
    die("Datbase Connection Failed, Something went wrong!");
}

mysqli_set_charset($conn, "utf8mb4");
