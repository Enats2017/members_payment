<?php
// include file
include_once('easebuzz-lib/easebuzz_payment_gateway.php');
include_once('./api/db_connection.php');
$config = include('./config/config.php');

$SALT = $config['SALT'];

$easebuzzObj = new Easebuzz($MERCHANT_KEY = null, $SALT, $ENV = null);
$result_json = $easebuzzObj->easebuzzResponse($_POST);
$res_data = json_decode($result_json, true);

// If Easebuzz returns the success data nested inside a 'data' key
$result = (isset($res_data['data']) && is_array($res_data['data'])) ? $res_data['data'] : $res_data;

$txnid = mysqli_real_escape_string($conn, $result['txnid'] ?? '');
$status = strtolower($result['status'] ?? 'failed');
$easepayid = mysqli_real_escape_string($conn, $result['easepayid'] ?? '');
$mode = mysqli_real_escape_string($conn, $result['mode'] ?? '');
$bank_ref = mysqli_real_escape_string($conn, $result['bank_ref_num'] ?? '');
$error_msg = mysqli_real_escape_string($conn, $result['error'] ?? ($result['error_Message'] ?? ''));
$hash = mysqli_real_escape_string($conn, $result['hash'] ?? '');
$raw_data = json_encode($res_data);

// 1. Log response
$conn->query("INSERT INTO payment_logs (txnid, event_type, raw_data, message) 
              VALUES ('$txnid', 'response', '" . mysqli_real_escape_string($conn, $raw_data) . "', 'Easebuzz response received')");

// 2. Fetch payment record to get the primary key
$pay_sql = "SELECT payment_tran_id FROM payments WHERE txnid = '$txnid'";
$pay_check = mysqli_query($conn, $pay_sql);
$pay_res = mysqli_fetch_assoc($pay_check);
$payment_tran_id = $pay_res['payment_tran_id'] ?? null;

if (!$payment_tran_id) {
    die("Error: Transaction not found in local records. [txnid: $txnid]");
}

// 3. Update payments table
$update_pay_sql = "UPDATE payments SET 
    easebuzz_txnid = '$easepayid', 
    status = '$status', 
    payment_mode = '$mode', 
    bank_ref_num = '$bank_ref', 
    error_msg = '$error_msg', 
    hash = '$hash', 
    raw_data = '" . mysqli_real_escape_string($conn, $raw_data) . "' 
    WHERE payment_tran_id = '$payment_tran_id'";

mysqli_query($conn, $update_pay_sql);

// Update payment_consent table
$update_consent_sql = "UPDATE payment_consent SET 
    easepayid = '$easepayid',
    status = '$status',
    bank_ref_num = '$bank_ref',
    response_json = '" . mysqli_real_escape_string($conn, $raw_data) . "',
    updated_at = NOW()
WHERE txnid = '$txnid'";

mysqli_query($conn, $update_consent_sql);


// 4. Handle success
if ($status === 'success') {
    $invoice_ids_str = $result['udf1'] ?? '';
    $membership_no = mysqli_real_escape_string($conn, $result['udf2'] ?? '');
    $invoice_ids = explode(',', $invoice_ids_str);
    
    foreach ($invoice_ids as $inv_internal_id) {
        $inv_internal_id = mysqli_real_escape_string($conn, trim($inv_internal_id));
        if (empty($inv_internal_id)) continue;

        // Determine which table the invoice belongs to
        $target_table = '';
        $chk_new = $conn->query("SELECT id FROM new_member_invoices WHERE id = '$inv_internal_id' AND Membership_number = '$membership_no'");
        if ($chk_new->num_rows > 0) {
            $target_table = 'new_member_invoices';
        } else {
            $chk_tbl = $conn->query("SELECT id FROM tbl_invoices_2024 WHERE id = '$inv_internal_id' AND Membership_number = '$membership_no'");
            if ($chk_tbl->num_rows > 0) {
                $target_table = 'tbl_invoices_2024';
            }
        }

        if ($target_table) {
            // Generate Receipt ID for this table
            $resId = $conn->query("SELECT MAX(receipt_id) + 1 as MaxId FROM $target_table");
            $receipt_id_obj = $resId->fetch_assoc();
            $next_receipt_id = $receipt_id_obj['MaxId'] ?? 1;
            if ($next_receipt_id < 1) $next_receipt_id = 1;

            $receipt_date = date('Y-m-d');
            
            // Update Invoice
            $sql_upd = "UPDATE $target_table SET 
                        `Received` = `Amount`, 
                        `status` = 1, 
                        `receipt_done` = 1, 
                        `receipt_date` = '$receipt_date', 
                        `receipt_id` = '$next_receipt_id', 
                        `payment_method` = 'Online', 
                        `transaction_no` = '$easepayid', 
                        `transaction_date` = '$receipt_date', 
                        `payment_tran_id` = '$payment_tran_id' 
                        WHERE id = '$inv_internal_id'";
            $conn->query($sql_upd);
        }
    }
    
    // Redirect logic
    if (count($invoice_ids) == 1) {
        $red_q = $conn->query("SELECT receipt_id, Category,Invoice_Id FROM new_member_invoices WHERE id = '{$invoice_ids[0]}' 
                               UNION 
                               SELECT receipt_id, Category,Invoice_Id FROM tbl_invoices_2024 WHERE id = '{$invoice_ids[0]}'");
        $red_data = $red_q->fetch_assoc();
        if ($red_data) {
            // header("Location: print_receipt.php?receipt_id=" . $red_data['receipt_id'] . "&Membership_number=" . $membership_no . "&Category=" . urlencode($red_data['Category'] . "&invId=" . urlencode($red_data['Invoice_Id'])));
            header("Location: print_receipt.php?receipt_id=" . $red_data['receipt_id'] .
                "&Membership_number=" . $membership_no .
                "&Category=" . urlencode($red_data['Category']) .
                "&invId=" . urlencode($red_data['Invoice_Id']));
            exit;
        }
    }
    
    header("Location: dashboard.php?status=success");
} else {
    header("Location: dashboard.php?status=failed&msg=" . urlencode($error_msg));
}
exit;
