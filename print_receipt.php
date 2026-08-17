<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    die("Access Denied");
}

require_once("api/db_connection.php");

$receipt_id = mysqli_real_escape_string($conn, isset($_GET['receipt_id']) ? $_GET['receipt_id'] : '');
$membership_number = mysqli_real_escape_string($conn, isset($_GET['Membership_number']) ? $_GET['Membership_number'] : '');

$fileterInvoiceId = isset($_GET['invId']) ? $_GET['invId'] : '';


if (empty($receipt_id) || empty($membership_number) || empty($fileterInvoiceId)) {
    die("Missing parameters.");
}

// Fetch by Invoice_Id
$sql = "SELECT gst_no, `Current_date` AS db_current_date, Invoice_Id, Membership_number, Category, Amount, year
        FROM new_member_invoices 
        WHERE Invoice_Id = ?";
$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die("Failed to prepare statement: " . $conn->error);
}
$stmt->bind_param("s", $fileterInvoiceId);
$stmt->execute();
$stmt->bind_result($gst_no, $db_current_date, $invoice_id, $Membership_number, $Category, $Amount, $year_val);

if (!$stmt->fetch()) {
    die("No invoice found.");
}


$stmt->close();


// ===== Generate Invoice Number =====
$date = $db_current_date;

$year = (int)date('Y', strtotime($date));
$month = (int)date('m', strtotime($date));
$day = (int)date('d', strtotime($date));

// Financial year logic
if ($month < 4 || ($month == 4 && $day < 1)) {
    $prefix = substr($year - 1, -2) . substr($year, -2);
} else {
    $prefix = substr($year, -2) . substr($year + 1, -2);
}

// Format invoice id
$formattedNumber = sprintf("%05d", $invoice_id);

// Final Invoice No
$invoice_number = $prefix . "\\CL-AC\\" . $formattedNumber;

// Format Date
$formatted_invoice_date = date("d-m-Y", strtotime($date));

// Fetch payment details using Core PHP
$sql = "SELECT * FROM new_member_invoices WHERE receipt_id = '$receipt_id' AND Membership_number = '$membership_number'";
$res = mysqli_query($conn, $sql);
$result = mysqli_fetch_assoc($res);

$category = "";

if($result['Category'] == a)
{
   $category = "Club";
} elseif($result['Category'] == b) {
      $category = "Life";
} elseif($result['Category'] == c) {
   $category = "Stand";
} elseif($result['Category'] == d) {
    $category = "'Lady Stand";
} elseif($result['Category'] == e) {
    $category = "Local";
} elseif($result['Category'] == f) {
    $category = "Local Corporate";
} elseif($result['Category'] == g) {
    $category = "Temp(Art.36)";
} elseif($result['Category'] == h) {
    $category = "Temp(Art.37)";
} elseif($result['Category'] == i) {
    $category = "Short Term";
} elseif($result['Category'] == j) {
    $category = "Invitee";
} else {
        $category = "N/A";
}
 


if (!$result) {
    // If not in new_member_invoices, try tbl_invoices_2024
    $sql = "SELECT *, '2024' as year FROM tbl_invoices_2024 WHERE receipt_id = '$receipt_id' AND Membership_number = '$membership_number'";
    $res = mysqli_query($conn, $sql);
    $result = mysqli_fetch_assoc($res);
}

$yearpinv = $result['year'];
$year_finpinv = $yearpinv . '-' . ($yearpinv+1);

if (!$result) {
    die("Receipt not found. (Query: $sql)");
}

// Fetch member details for address
$sql_m = "SELECT Title, Membername, Surname, Address1, Address2, Address3, Address4, Address5 FROM tbl_member WHERE Membershipnumber = '$membership_number'";
$res_m = mysqli_query($conn, $sql_m);
$member = mysqli_fetch_assoc($res_m);

function numberToWords($number) {
    $dictionary  = array(
        0 => 'zero', 1 => 'one', 2 => 'two', 3 => 'three', 4 => 'four',
        5 => 'five', 6 => 'six', 7 => 'seven', 8 => 'eight', 9 => 'nine',
        10 => 'ten', 11 => 'eleven', 12 => 'twelve', 13 => 'thirteen',
        14 => 'fourteen', 15 => 'fifteen', 16 => 'sixteen',
        17 => 'seventeen', 18 => 'eighteen', 19 => 'nineteen',
        20 => 'twenty', 30 => 'thirty', 40 => 'forty', 50 => 'fifty',
        60 => 'sixty', 70 => 'seventy', 80 => 'eighty', 90 => 'ninety',
        100 => 'hundred', 1000 => 'thousand', 100000 => 'lakh', 10000000 => 'crore'
    );

    if ($number < 21) return $dictionary[$number];

    if ($number < 100)
        return $dictionary[(int)($number / 10) * 10] . (($number % 10) ? ' ' . $dictionary[$number % 10] : '');

    if ($number < 1000)
        return $dictionary[(int)($number / 100)] . ' hundred' . (($number % 100) ? ' ' . numberToWords($number % 100) : '');

    if ($number < 100000)
        return numberToWords((int)($number / 1000)) . ' thousand' . (($number % 1000) ? ' ' . numberToWords($number % 1000) : '');

    if ($number < 10000000)
        return numberToWords((int)($number / 100000)) . ' lakh' . (($number % 100000) ? ' ' . numberToWords($number % 100000) : '');

    return numberToWords((int)($number / 10000000)) . ' crore' . (($number % 10000000) ? ' ' . numberToWords($number % 10000000) : '');
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt - <?php echo $receipt_id; ?></title>
    <style>
        body { font-family: sans-serif; font-size: 13px; color: #333; background: #f0f2f5; }
        .receipt-container {
            /*width: 700px;*/
            width: 100%;
            max-width: 700px;
            margin: 20px auto;
            border: 1px solid #ccc;
            padding: 20px;
            background: #fff;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .header { text-align: center; border-bottom: 2px solid #1a2744; padding-bottom: 10px; margin-bottom: 20px; }
        .row { display: flex; justify-content: space-between; margin-bottom: 15px; }
        .col { width: 48%; }
        .footer { margin-top: 40px; border-top: 1px dotted #999; padding-top: 10px; text-align: center; }
        .amount-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .amount-table th, .amount-table td { border: 1px solid #eee; padding: 10px; text-align: left; }
        .amount-table .total-row { font-weight: bold; background: #f9f9f9; }
        
        .action-bar { 
            width: 700px; 
            margin: 20px auto 0; 
            display: flex; 
            justify-content: space-between; 
            align-items: center;
        }

        .btn {
            padding: 8px 16px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            border: none;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back { background: #1a2744; color: #fff; }
        .btn-print { background: #fff; border: 1px solid #ccc; color: #333; }

   /*   @media print {
            .action-bar { display: none; }
            body { background: #fff; }
            .receipt-container { margin: 0; box-shadow: none; border: none; width: 100%; }
        }*/


            @media print {
        .action-bar {
            display: none;
        }

        body {
            background: #fff;
        }

        .receipt-container {
            width: 700px;
            max-width: 700px;
            margin: 0 auto;
            box-shadow: none;
            border: none;
        }
    }
    </style>
</head>
<body>
    <div class="action-bar">
        <a href="dashboard.php" class="btn btn-back">
            &larr; Back to History
        </a>
        <button onclick="window.print()" class="btn btn-print">
            Print Receipt
        </button>
    </div>

    <div class="receipt-container">
        <div class="header">
            <img src="assets/images/rwitc_logo3.png" style="max-height: 50px;"><br>
            <h2 style="margin: 5px 0;">Royal Western India Turf Club, Ltd</h2>
            <h3 style="margin: 5px 0;">CIN :  U91990MH1925PLC001182</h3>
            <p style="margin: 0;">OFFICE COPY / MEMBER COPY</p>
        </div>

        <div class="row">
            <div class="col">
                <strong>To:</strong><br>
                <!-- <?php echo htmlspecialchars($member['Title'] . ' ' . $member['Membername'] . ' ' . $member['Surname']); ?><br> -->
                <?php echo htmlspecialchars($member['Title'] . ' ' . $member['Membername']); ?><br>
                <?php echo htmlspecialchars($member['Address1']); ?><br>
                <?php echo htmlspecialchars($member['Address2']); ?><br>
                <?php echo htmlspecialchars($member['Address3']); ?>
            </div>
            <div class="col" style="text-align: right;">
                <strong>Receipt No:</strong> <?php echo htmlspecialchars($result['receipt_id']); ?> |
                <strong>Date:</strong> <?php echo date('d-m-Y', strtotime($result['receipt_date'])); ?><br>
                <strong>INV.NOS:</strong> <?php echo $invoice_number; ?> |
                <strong>INV DATE:</strong> <?php echo $formatted_invoice_date; ?>
                <strong>Membership No:</strong> <?php echo htmlspecialchars($result['Membership_number']); ?><br>
                <strong>Category:</strong> <?php echo $category; ?>
            </div>
        </div>

        <!-- <p>Received with thanks the sum of <strong>Rs. <?php echo number_format($result['Received'], 2); ?></strong> by <strong><?php echo htmlspecialchars($result['payment_method']); ?></strong>.</p> -->

        <p>Received with thanks an online payment of <strong>Rs. <?php echo number_format($result['Received'], 2); ?></strong></p>
        
        <table class="amount-table">
            <thead>
                <tr>
                    <th>Narration</th>
                    <th style="text-align: right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Annual Charges as per Article 24A of the Articles of Association - 
                        <?php echo '[' . htmlspecialchars($year_finpinv) . ']'; ?>
                    <td style="text-align: right;"><?php echo number_format($result['Received'], 2); ?></td>
                </tr>
                <tr class="total-row">
                    <td>Total Amount Received</td>
                    <td style="text-align: right;">₹ <?php echo number_format($result['Received'], 2); ?></td>
                </tr>
            </tbody>
        </table>
        <p style="margin-top:10px; font-style: italic;">
            <strong>Amount in words:</strong> 
            <?php echo ucfirst(numberToWords((int)$result['Received'])); ?> rupees only (Incl.GST)
        </p>

        <div class="row" style="margin-top: 40px;">
            <div class="col">
                <p><strong>Transaction No:</strong> <?php echo htmlspecialchars($result['transaction_no']); ?></p>
                <!-- <p style="font-size: 11px;">* Cheque subject to realisation</p> -->
            </div>
           <!--  <div class="col" style="text-align: right;">
                <br><br>
                <p>__________________________</p>
                <p>For RWITC Ltd.</p>
            </div> -->
        </div>

        <div class="footer">
            <p style="font-size: 11px; color: #777;">This is a system-generated electronic receipt. No signature or physical stamp is required.</p>
        </div>
    </div>
</body>
</html>
