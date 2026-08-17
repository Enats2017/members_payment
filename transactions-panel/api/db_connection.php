<?php
$config = include(__DIR__ . '/../config/config.php');

$conn = new mysqli(
    $config['DB_HOST'],
    $config['DB_USER'],
    $config['DB_PASSWORD'],
    $config['DB_NAME']
);

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'error' => 'DB Connection failed: ' . $conn->connect_error]));
}

$conn->set_charset('utf8mb4');
