<?php
header('Content-Type: application/json');

include_once(__DIR__ . '/../auth_guard.php');
include_once(__DIR__ . '/db_connection.php');

$date_from     = $_GET['date_from']    ?? date('Y-m-d', strtotime('-7 days'));
$date_to       = $_GET['date_to']      ?? date('Y-m-d');
$easebuzz_id   = trim($_GET['easebuzz_id']  ?? '');
$txn_id        = trim($_GET['txn_id']       ?? '');
$status_filter = strtolower(trim($_GET['status'] ?? ''));
$page          = max(1, (int)($_GET['page'] ?? 1));
$per_page      = 20;
$offset        = ($page - 1) * $per_page;

// Build WHERE
$where_parts   = [];
$where_parts[] = "DATE(p.created_at) BETWEEN '" . mysqli_real_escape_string($conn, $date_from) . "' AND '" . mysqli_real_escape_string($conn, $date_to) . "'";

if ($easebuzz_id !== '') {
    $where_parts[] = "p.easebuzz_txnid LIKE '%" . mysqli_real_escape_string($conn, $easebuzz_id) . "%'";
}
if ($txn_id !== '') {
    $where_parts[] = "p.txnid LIKE '%" . mysqli_real_escape_string($conn, $txn_id) . "%'";
}
$allowed_statuses = ['success', 'failed', 'pending', 'usercancelled'];
if ($status_filter !== '' && in_array($status_filter, $allowed_statuses)) {
    $where_parts[] = "LOWER(p.status) = '" . mysqli_real_escape_string($conn, $status_filter) . "'";
}

$where_sql = 'WHERE ' . implode(' AND ', $where_parts);

// Total count
$count_res  = $conn->query("SELECT COUNT(*) as total FROM payments p $where_sql");
$total_rows = $count_res ? (int)$count_res->fetch_assoc()['total'] : 0;

// Fetch rows
$sql = "SELECT
            p.payment_tran_id,
            p.txnid,
            p.easebuzz_txnid,
            p.amount,
            p.name,
            p.email,
            p.phone,
            p.productinfo,
            p.status,
            p.payment_mode,
            p.bank_ref_num,
            p.error_msg,
            p.created_at
        FROM payments p
        $where_sql
        ORDER BY p.created_at DESC
        LIMIT $per_page OFFSET $offset";

$res  = $conn->query($sql);
$rows = [];
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $rows[] = $row;
    }
}

// Summary stats
$stats_sql = "SELECT
    COUNT(*) as total_txn,
    SUM(CASE WHEN status='success' THEN 1 ELSE 0 END) as success_count,
    SUM(CASE WHEN status='failed'  THEN 1 ELSE 0 END) as failed_count,
    SUM(CASE WHEN status='success' THEN amount ELSE 0 END) as total_amount
FROM payments p $where_sql";
$stats_res = $conn->query($stats_sql);
$stats     = $stats_res ? $stats_res->fetch_assoc() : [];

echo json_encode([
    'success'     => true,
    'data'        => $rows,
    'total'       => $total_rows,
    'page'        => $page,
    'per_page'    => $per_page,
    'total_pages' => (int)ceil($total_rows / $per_page),
    'stats'       => $stats,
]);
