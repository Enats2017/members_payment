<?php
include_once(__DIR__ . '/../auth_guard.php');
include_once(__DIR__ . '/db_connection.php');

$year      = trim($_GET['year']      ?? '');
$member_id = trim($_GET['member_id'] ?? '');
$name      = trim($_GET['name']      ?? '');
$status    = trim($_GET['status']    ?? 'pending');

// $where_parts = [];
// if ($status === 'completed') {
//     $where_parts[] = "i.status = 1";
// } else {
//     $where_parts[] = "i.status = 0";
// }


$where_parts = [];

if ($status === 'completed') {
    $where_parts[] = "i.status = 1";
} elseif ($status === 'pending') {
    $where_parts[] = "i.status = 0";
}
$where_parts[] = "i.delete_status = 0";

if ($year !== '')      $where_parts[] = "i.year = '" . mysqli_real_escape_string($conn, $year) . "'";
if ($member_id !== '') $where_parts[] = "i.Membership_number LIKE '%" . mysqli_real_escape_string($conn, $member_id) . "%'";
if ($name !== '') {
    $n = mysqli_real_escape_string($conn, $name);
    $where_parts[] = "(m.Membername LIKE '%$n%' OR m.Surname LIKE '%$n%')";
}
$where_sql = 'WHERE ' . implode(' AND ', $where_parts);

$res = $conn->query("
    SELECT i.Invoice_Id, i.Membership_number,
       CONCAT(COALESCE(m.Title,''),' ',COALESCE(m.Membername,''),' ',COALESCE(m.Surname,'')) AS member_name,
       i.year, i.Amount,
       CASE 
           WHEN i.status = 1 THEN 'Completed'
           ELSE 'Pending'
       END AS invoice_status,
       m.Email, m.Mobile
    FROM new_member_invoices i
    LEFT JOIN tbl_member m ON m.Membershipnumber = i.Membership_number
    $where_sql
    ORDER BY i.year DESC, i.id DESC
");

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="invoices_' . date('Ymd_His') . '.csv"');
$out = fopen('php://output', 'w');
fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
fputcsv($out, ['Invoice No','Member ID','Member Name','Financial Year','Amount', 'Status', 'Email','Mobile']);
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $row['year'] = $row['year'] . '-' . (intval($row['year'])+1);
        fputcsv($out, array_values($row));
    }
}
fclose($out);
exit;