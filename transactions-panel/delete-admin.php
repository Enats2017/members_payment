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

// Prevent deleting the current user
if (isset($_SESSION['cms_admin_id']) && $_SESSION['cms_admin_id'] == $id) {
    echo json_encode(['success' => false, 'message' => 'Cannot delete your own account']);
    exit;
}

// Delete admin user
$stmt = $conn->prepare("DELETE FROM admin_users WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Admin user deleted successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to delete admin user']);
}

$conn->close();
