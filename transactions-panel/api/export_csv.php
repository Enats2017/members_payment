<?php
include_once(__DIR__ . '/../auth_guard.php');
include_once(__DIR__ . '/db_connection.php');

$date_from     = $_GET['date_from']   ?? date('Y-m-d', strtotime('-7 days'));
$date_to       = $_GET['date_to']     ?? date('Y-m-d');
$easebuzz_id   = trim($_GET['easebuzz_id'] ?? '');
$txn_id        = trim($_GET['txn_id']      ?? '');
$status_filter = strtolower(trim($_GET['status'] ?? ''));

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

$sql = "SELECT
    p.easebuzz_txnid,
    p.txnid,
    p.name,
    p.email,
    p.phone,
    p.amount,
    p.productinfo,
    p.payment_mode,
    p.bank_ref_num,
    p.status,
    p.error_msg,
    p.created_at
FROM payments p
$where_sql
ORDER BY p.created_at DESC";

$res = $conn->query($sql);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="transactions_' . date('Ymd_His') . '.csv"');

$out = fopen('php://output', 'w');
fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM for Excel

fputcsv($out, ['Easebuzz ID', 'Transaction ID', 'Name', 'Email', 'Phone', 'Amount', 'Payment Category', 'Transaction Type', 'Bank Ref', 'Status', 'Error Message', 'Date']);

if ($res) {
    while ($row = $res->fetch_assoc()) {
        fputcsv($out, array_values($row));
    }
}

fclose($out);
exit;
