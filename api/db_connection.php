<?php

$username  = "root";
$password  = "";
$server_name = "localhost";
$db_name  = "db_cms";

$conn = mysqli_connect($server_name, $username, $password, $db_name);

if (!$conn) {
    die("Datbase Connection Failed, Something went wrong!");
}

mysqli_set_charset($conn, "utf8mb4");
