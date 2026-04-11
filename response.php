<?php
// include file
include_once('easebuzz-lib/easebuzz_payment_gateway.php');
include_once('./api/db_connection.php');
$config = include('./config/config.php');



// salt for testing env
$SALT = $config['SALT'];

/*
    * Get the API response and verify response is correct or not.
    *
    * params string $easebuzzObj - holds the object of Easebuzz class.
    * params array $_POST - holds the API response array.
    * params string $SALT - holds the merchant salt key.
    * params array $result - holds the API response array after valification of API response.
    *
    * ##Return values
    *
    * - return array $result - hoids API response after varification.
    * 
    * @params string $easebuzzObj - holds the object of Easebuzz class.
    * @params array $_POST - holds the API response array.
    * @params string $SALT - holds the merchant salt key.
    * @params array $result - holds the API response array after valification of API response.
    *
    * @return array $result - hoids API response after varification.
    *
    */
$easebuzzObj = new Easebuzz($MERCHANT_KEY = null, $SALT, $ENV = null);

$result = $easebuzzObj->easebuzzResponse($_POST);

// ===== GET RESPONSE =====
$txnid = $result['txnid'] ?? '';
$status = strtolower($result['status'] ?? 'failed');

// ===== SAVE LOG =====
$conn->query("INSERT INTO payment_logs 
        (txnid, event_type, raw_data, message) 
        VALUES (
        '$txnid',
        'response',
        '" . json_encode($result) . "',
        'Payment response received'
        )");

// ===== CHECK TXN EXISTS =====
$check = $conn->prepare("SELECT id FROM payments WHERE txnid = ?");
$check->bind_param("s", $txnid);
$check->execute();
$result_check = $check->get_result();

if ($result_check->num_rows == 0) {
    die("Invalid Transaction ID");
}

// ===== UPDATE PAYMENT TABLE =====
$stmt = $conn->prepare("UPDATE payments SET
    easebuzz_txnid = ?,
    status = ?,
    payment_mode = ?,
    bank_ref_num = ?,
    error_msg = ?,
    hash = ?
WHERE txnid = ?");

// ===== GET VALUES FROM RESPONSE =====
$easebuzz_txnid = $result['easepayid'] ?? '';
$mode = $result['mode'] ?? '';
$bank_ref = $result['bank_ref_num'] ?? '';
$error = $result['error'] ?? '';
$hash = $result['hash'] ?? '';

// ===== BIND DATA =====
$stmt->bind_param(
    "sssssss",
    $easebuzz_txnid,
    $status,
    $mode,
    $bank_ref,
    $error,
    $hash,
    $txnid
);

// ===== EXECUTE =====
if ($stmt->execute()) {
    // update success
} else {
    echo "Update failed: " . $stmt->error;
}
