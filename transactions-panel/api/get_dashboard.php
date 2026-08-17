<?php
header('Content-Type: application/json');

include_once(__DIR__ . '/../auth_guard.php');
include_once(__DIR__ . '/db_connection.php');

$date_from = $_GET['date_from'] ?? date('Y-m-d', strtotime('-5 days'));
$date_to   = $_GET['date_to']   ?? date('Y-m-d');

$df = mysqli_real_escape_string($conn, $date_from);
$dt = mysqli_real_escape_string($conn, $date_to);

$stats_sql = "SELECT
    COUNT(*) AS total_txn,
    SUM(CASE WHEN status='success' THEN 1 ELSE 0 END) AS success_count,
    SUM(CASE WHEN status='failed' THEN 1 ELSE 0 END) AS failed_count,
    SUM(CASE WHEN status='success' THEN amount ELSE 0 END) AS total_amount
FROM payments
WHERE DATE(created_at) BETWEEN '$df' AND '$dt'";

$stats_res = $conn->query($stats_sql);
$stats = $stats_res ? $stats_res->fetch_assoc() : [];

$total   = (int)($stats['total_txn'] ?? 0);
$success = (int)($stats['success_count'] ?? 0);
$amount  = (float)($stats['total_amount'] ?? 0);

$success_pct = $total > 0 ? round($success / $total * 100, 2) : 0;

$settlement = 0;

$ded_sql = "SELECT amount, raw_data
FROM payments
WHERE status='success'
AND DATE(created_at) BETWEEN '$df' AND '$dt'";

$ded_res = $conn->query($ded_sql);

if($ded_res){
    while($row = $ded_res->fetch_assoc()) {

        $amt = (float)$row['amount'];

        $raw = json_decode($row['raw_data'], true);

        $deduction_percentage =
            (float)($raw['data']['deduction_percentage'] ?? 0);

        $deduction =
            ($amt * $deduction_percentage) / 100;

        $settlement += ($amt - $deduction);
    }
}

$chart_sql = "SELECT
    DATE(created_at) AS txn_date,
    SUM(CASE WHEN status='success' THEN 1 ELSE 0 END) AS success_count,
    SUM(CASE WHEN status='failed' THEN 1 ELSE 0 END) AS failed_count
FROM payments
WHERE DATE(created_at) BETWEEN '$df' AND '$dt'
GROUP BY DATE(created_at)
ORDER BY txn_date ASC";

$chart_res = $conn->query($chart_sql);

$chart_map = [];

if ($chart_res) {
    while ($row = $chart_res->fetch_assoc()) {
        $chart_map[$row['txn_date']] = $row;
    }
}


$all_dates = [];
$cur = new DateTime($date_from);
$end = new DateTime($date_to);
while ($cur <= $end) {
    $d = $cur->format('Y-m-d');
    $all_dates[] = [
        'date'    => $d,
        'success' => (int)($chart_map[$d]['success_count'] ?? 0),
        'failed'  => (int)($chart_map[$d]['failed_count']  ?? 0),
    ];
    $cur->modify('+1 day');
}

echo json_encode([
    'success'       => true,
    'success_count' => $success,
    'total_amount'  => $amount,
    'settlement'    => $settlement,
    'success_pct'   => $success_pct,
    'chart'         => $all_dates,
]);
