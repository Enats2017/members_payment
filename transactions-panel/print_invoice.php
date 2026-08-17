<?php
session_start();
// echo '<pre>';print_r($_SESSION);exit;
if (!isset($_SESSION['cms_admin_logged_in']) || $_SESSION['cms_admin_logged_in'] !== true) {
    die("Access Denied");
}

require_once("api/db_connection.php");

// Retrieve Invoice ID from GET parameters
$fileterInvoiceId = isset($_GET['invId']) ? $_GET['invId'] : '';

if (empty($fileterInvoiceId)) {
    die("Invoice ID is missing.");
}

// Fetch by Invoice_Id
$sql = "SELECT Title, Name, Address1, Address2, Address3, Address4, Address5, gst_no, `Current_date` AS db_current_date, Invoice_Id, Membership_number, Category, Amount, year
        FROM new_member_invoices 
        WHERE Invoice_Id = ?";
$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die("Failed to prepare statement: " . $conn->error);
}
$stmt->bind_param("s", $fileterInvoiceId);
$stmt->execute();
$stmt->bind_result($title, $member_name, $address1, $address2, $address3, $address4, $address5, $gst_no, $db_current_date, $invoice_id, $Membership_number, $Category, $Amount, $year_val);

if (!$stmt->fetch()) {
    die("No invoice found.");
}
$stmt->close();

$member_address = trim($address1 . ', ' . $address2 . ', ' . $address3 . ', ' . $address4 . ',' . $address5, ', ');
$titleName = $title . ' ' . $member_name;
$gst_in = !empty($gst_no) ? $gst_no : "  - ";

$date = $db_current_date;
$year = (int)date('Y', strtotime($date));
$month = (int)date('m', strtotime($date));
$day = (int)date('d', strtotime($date));

// Determine the financial year prefix
if ($month < 4 || ($month == 4 && $day < 1)) {
    $prefix = substr($year - 1, -2) . substr($year, -2);
} else {
    $prefix = substr($year, -2) . substr($year + 1, -2);
}
$formattedNumber = sprintf("%05d", $invoice_id);
$invoice_number = " $prefix\\CL-AC\\" . $formattedNumber;

$formatted_date = date("d-m-Y", strtotime($date));

$name_of_club = ''; 
if (strtolower($Category) == 'b') {
    $name_of_club = 'Life';
} elseif (strtolower($Category) == 'a') {
    $name_of_club = 'Club';
}

// Tax calculation (hardcoded for now as per down.php reference)
$taxable_value = $Amount / 1.18;
$gst_amt = ($Amount - $taxable_value) / 2;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice - <?php echo $invoice_number; ?></title>
    <style>
        /*body { font-family: sans-serif; font-size: 12px; }*/
        body {
                font-family: sans-serif;
                font-size: 12px;
                padding: 20px;
             }
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
        }
        .center {
            margin: auto;
            width: 85%;
        }
        .cen {
            text-align: center;
        }
        .right {
            text-align: right;
            padding-right: 10px;
        }
        th, td {
            padding: 8px;
        }
        #heigt {
            font-size: 18px;
            font-weight: bolder;
        }
        .logo-img { max-height: 60px; }
        .action-bar { 
                width: 85%;
                margin: 20px auto 10px; 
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

            .btn-back { 
                background: #1a2744; 
                color: #fff; 
            }

            .btn-print { 
                background: #fff; 
                border: 1px solid #ccc; 
                color: #333; 
            }

            @media print {

                .action-bar {
                    display: none !important;
                }

                body {
                    background: #fff;
                    padding: 20px;
                }

                .center {
                    width: 85%;
                    margin: auto;
                }
            }
    </style>
</head>
<body>
   <!--  <div style="text-align:right; margin-bottom: 10px;">
        <button onclick="window.print()">Print Invoice</button>
    </div> -->
    <div class="action-bar">
      <!--   <a href="invoices.php" class="btn btn-back">
            &larr; Back to History
        </a> -->

        <button onclick="window.print()" class="btn btn-print">
            Print Invoice
        </button>
  </div>
    <table class="center">
        <tr>
            <td colspan="9" class="cen" id="heigt">TAX INVOICE</td>
        </tr>
        <tr>
            <td class="cen"><img src="../assets/images/rwitc_logo3.png" class="logo-img"></td>
            <td colspan="8" class="cen">
                <h3>Royal Western India Turf Club, Ltd</h3>
                Race Course, Mahalaxmi<br>
                Mumbai 400034<br>
                Maharashtra, Code-27<br>
                CIN: U91990MH1925PLC001182
            </td>
        </tr>
        <tr>
            <td colspan="4">NAME: <?php echo htmlspecialchars($titleName); ?></td>
            <td colspan="5">INV.NOS: <?php echo $invoice_number; ?></td>
        </tr>
        <tr>
            <td colspan="4"><?php echo htmlspecialchars($member_address); ?></td>
            <td colspan="5">DATE: <?php echo $formatted_date; ?></td>
        </tr>
        <tr>
            <td colspan="4">Members GST No.:- <?php echo $gst_in; ?></td>
            <td colspan="5">GSTIN: 27AABCR8519H1Z6</td>
        </tr>
        <tr>
            <td colspan="4">Membership No.: <?php echo $Membership_number; ?> <span> ( <?php echo $name_of_club; ?> )</span></td>
            <td colspan="5" style="text-align:center;">All Value and Tax Figure in Rupees</td>
        </tr>
        <tr>
            <td>NATURE OF SERVICE</td>
            <td>HSN<br>SAC</td>
            <td>TAXABLE VALUE</td>
            <td colspan="2">CENTRAL TAX</td>
            <td colspan="2">STATE TAX</td>
            <td colspan="2">INTEGRATED TAX</td>
        </tr>
        <tr>
            <td colspan="3"></td>
            <td>%</td>
            <td>Amt</td>
            <td>%</td>
            <td>Amt</td>
            <td>%</td>
            <td>Amt</td>
        </tr>
        <tr>
            <td><span>Annual Charges as per Article 24A-AOA</span></td>
            <td>999599</td>
            <td class="right"><?php echo number_format($taxable_value, 2); ?></td>
            <td>9.00</td>
            <td><?php echo number_format($gst_amt, 2); ?></td>
            <td>9.00</td>
            <td><?php echo number_format($gst_amt, 2); ?></td>
            <td>0.00</td>
            <td>0.00</td>
        </tr>
        <tr>
            <td colspan="2">Total Taxable Value:</td>
            <td class="right"><?php echo number_format($taxable_value, 2); ?></td>
            <td></td>
            <td><?php echo number_format($gst_amt, 2); ?></td>
            <td></td>
            <td><?php echo number_format($gst_amt, 2); ?></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td colspan="2">Total GST:</td>
            <td class="right"><?php echo number_format($gst_amt * 2, 2); ?></td>
            <td colspan="7"></td>
        </tr>
        <tr>
            <td colspan="2">Total Invoice Value:</td>
            <td class="right"><?php echo number_format($Amount, 2); ?></td>
            <td colspan="7"></td>
        </tr>
        <tr>
            <td colspan="9">Narration :- <span> Annual Charges as per Article 24A of the Articles of Association</span></td>
        </tr>
        <tr>
            <td colspan="9">RUPEES <?php echo strtoupper(terbilang($Amount)); ?> ONLY.</td>
        </tr>
        <tr>
            <td colspan="9" style="font-size: 10px; text-align:center;">E&OE This is a computer-generated invoice. Signature not required.</td>
        </tr>
    </table>
</body>
</html>
<?php
// Simple function to convert number to words (very basic)
function terbilang($number) {
    $hyphen      = '-';
    $conjunction = ' and ';
    $separator   = ', ';
    $negative    = 'negative ';
    $decimal     = ' point ';
    $dictionary  = array(
        0                   => 'zero',
        1                   => 'one',
        2                   => 'two',
        3                   => 'three',
        4                   => 'four',
        5                   => 'five',
        6                   => 'six',
        7                   => 'seven',
        8                   => 'eight',
        9                   => 'nine',
        10                  => 'ten',
        11                  => 'eleven',
        12                  => 'twelve',
        13                  => 'thirteen',
        14                  => 'fourteen',
        15                  => 'fifteen',
        16                  => 'sixteen',
        17                  => 'seventeen',
        18                  => 'eighteen',
        19                  => 'nineteen',
        20                  => 'twenty',
        30                  => 'thirty',
        40                  => 'fourty',
        50                  => 'fifty',
        60                  => 'sixty',
        70                  => 'seventy',
        80                  => 'eighty',
        90                  => 'ninety',
        100                 => 'hundred',
        1000                => 'thousand',
        1000000             => 'million'
    );
   
    if (!is_numeric($number)) return false;
    if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) return false;

    if ($number < 0) return $negative . terbilang(abs($number));

    $string = $fraction = null;
    if (strpos($number, '.') !== false) {
        list($number, $fraction) = explode('.', $number);
    }

    switch (true) {
        case $number < 21:
            $string = $dictionary[$number];
            break;
        case $number < 100:
            $tens   = ((int) ($number / 10)) * 10;
            $units  = $number % 10;
            $string = $dictionary[$tens];
            if ($units) {
                $string .= $hyphen . $dictionary[$units];
            }
            break;
        case $number < 1000:
            $hundreds  = $number / 100;
            $remainder = $number % 100;
            $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
            if ($remainder) {
                $string .= $conjunction . terbilang($remainder);
            }
            break;
        default:
            $baseUnit = pow(1000, floor(log($number, 1000)));
            $numBaseUnits = (int) ($number / $baseUnit);
            $remainder = $number % $baseUnit;
            $string = terbilang($numBaseUnits) . ' ' . $dictionary[$baseUnit];
            if ($remainder) {
                $string .= $remainder < 100 ? $conjunction : $separator;
                $string .= terbilang($remainder);
            }
            break;
    }
    return $string;
}
?>
