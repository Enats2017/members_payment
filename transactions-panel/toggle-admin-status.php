<?php
session_start();
$config = require __DIR__ . '/config/config.php';

$conn = new mysqli(
    $config['DB_HOST'],
    $config['DB_USER'],
    $config['DB_PASSWORD'],
    $config['DB_NAME']
);

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database Connection Failed']);
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid ID']);
    exit;
}

// Get current status
$stmt = $conn->prepare("SELECT status FROM admin_users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    echo json_encode(['success' => false, 'message' => 'User not found']);
    exit;
}

$newStatus = $row['status'] ? 0 : 1;

// Update status
$updateStmt = $conn->prepare("UPDATE admin_users SET status = ? WHERE id = ?");
$updateStmt->bind_param("ii", $newStatus, $id);

if ($updateStmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update status']);
}

$conn->close();

