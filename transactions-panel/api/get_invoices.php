<?php
header('Content-Type: application/json');
include_once(__DIR__ . '/../auth_guard.php');
include_once(__DIR__ . '/db_connection.php');

$year      = trim($_GET['year']      ?? '');
$member_id = trim($_GET['member_id'] ?? '');
$name      = trim($_GET['name']      ?? '');
$status    = trim($_GET['status']    ?? 'pending');
$page      = max(1, (int)($_GET['page'] ?? 1));
$per_page  = 10;
$offset    = ($page - 1) * $per_page;

$where_parts   = [];
// if ($status === 'completed') {
//     $where_parts[] = "i.status = 1";
// } else {
//     $where_parts[] = "i.status = 0";
// }

if ($status === 'completed') {
    $where_parts[] = "i.status = 1";
} elseif ($status === 'pending') {
    $where_parts[] = "i.status = 0";
}

$where_parts[] = "i.delete_status = 0";

if ($year !== '') {
    $where_parts[] = "i.year = '" . mysqli_real_escape_string($conn, $year) . "'";
}
if ($member_id !== '') {
    $where_parts[] = "i.Membership_number LIKE '%" . mysqli_real_escape_string($conn, $member_id) . "%'";
}
if ($name !== '') {
    $esc_name = mysqli_real_escape_string($conn, $name);
    $where_parts[] = "(m.Membername LIKE '%$esc_name%' OR m.Surname LIKE '%$esc_name%')";
}

$where_sql = 'WHERE ' . implode(' AND ', $where_parts);

// Total count
$count_res  = $conn->query("
    SELECT COUNT(*) as total
    FROM new_member_invoices i
    LEFT JOIN tbl_member m ON m.Membershipnumber = i.Membership_number
    $where_sql
    ");
$total_rows = $count_res ? (int)$count_res->fetch_assoc()['total'] : 0;

// Rows
$sql = "
SELECT
i.id,
i.Invoice_Id,
i.Membership_number,
i.year,
i.Amount,
i.Category,
i.status,
CONCAT(COALESCE(m.Title,''),' ',COALESCE(m.Membername,'')) AS member_name,
m.Email,
m.Mobile
FROM new_member_invoices i
LEFT JOIN tbl_member m ON m.Membershipnumber = i.Membership_number
$where_sql
ORDER BY i.year DESC, i.id DESC
LIMIT $per_page OFFSET $offset
";

$res  = $conn->query($sql);
$rows = [];
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $rows[] = $row;
    }
}

// Stats (respects current filters)
$stats_sql = "
SELECT
COUNT(*) as total_invoices,
SUM(i.Amount) as total_amount,
COUNT(DISTINCT i.Membership_number) as unique_members
FROM new_member_invoices i
LEFT JOIN tbl_member m ON m.Membershipnumber = i.Membership_number
$where_sql
";
$stats_res = $conn->query($stats_sql);
$stats     = $stats_res ? $stats_res->fetch_assoc() : [];

// Build WHERE clause for paid/pending without status filter (respects year, member_id, name filters)
$where_parts_for_counts = [];
$where_parts_for_counts[] = "i.delete_status = 0";
if ($year !== '') {
    $where_parts_for_counts[] = "i.year = '" . mysqli_real_escape_string($conn, $year) . "'";
}
if ($member_id !== '') {
    $where_parts_for_counts[] = "i.Membership_number LIKE '%" . mysqli_real_escape_string($conn, $member_id) . "%'";
}
if ($name !== '') {
    $esc_name = mysqli_real_escape_string($conn, $name);
    $where_parts_for_counts[] = "(m.Membername LIKE '%$esc_name%' OR m.Surname LIKE '%$esc_name%')";
}
$where_sql_for_counts = 'WHERE ' . implode(' AND ', $where_parts_for_counts);

// Get total paid invoices (respects current filters except status)
$paid_res = $conn->query("
    SELECT COUNT(DISTINCT i.id) as total 
    FROM new_member_invoices i
    LEFT JOIN tbl_member m ON m.Membershipnumber = i.Membership_number
    $where_sql_for_counts AND i.status = 1
");
$paid_result = $paid_res ? $paid_res->fetch_assoc() : ['total' => 0];
$stats['total_paid_invoices'] = (int)$paid_result['total'];

// Get total pending invoices (respects current filters except status)
$pending_res = $conn->query("
    SELECT COUNT(*) as total 
    FROM new_member_invoices i
    LEFT JOIN tbl_member m ON m.Membershipnumber = i.Membership_number
    $where_sql_for_counts AND i.status = 0
");
$pending_result = $pending_res ? $pending_res->fetch_assoc() : ['total' => 0];
$stats['total_pending_invoices'] = (int)$pending_result['total'];

// Year list for dropdown
// $years_res = $conn->query("SELECT DISTINCT year FROM new_member_invoices WHERE status=0 AND delete_status=0 ORDER BY year DESC");
if ($status === 'completed') {
    $year_status_cond = "status=1";
} elseif ($status === 'pending') {
    $year_status_cond = "status=0";
} else {
    $year_status_cond = "1=1"; // All statuses
}
$years_res = $conn->query("SELECT DISTINCT year FROM new_member_invoices WHERE $year_status_cond AND delete_status=0 ORDER BY year DESC");
$years = [];
if ($years_res) {
    while ($y = $years_res->fetch_assoc()) $years[] = $y['year'];
}

echo json_encode([
    'success'     => true,
    'data'        => $rows,
    'total'       => $total_rows,
    'page'        => $page,
    'per_page'    => $per_page,
    'total_pages' => (int)ceil($total_rows / $per_page),
    'stats'       => $stats,
    'years'       => $years,
]);