<?php
// include file
include_once('easebuzz-lib/easebuzz_payment_gateway.php');
include_once('./api/db_connection.php');
$config = include('./config/config.php');

/*
    * Create object for call easepay payment gate API and Pass required data into constructor.
    * Get API response.
    *  
    * param string $_GET['apiname'] - holds the API name.
    * param  string $MERCHANT_KEY - holds the merchant key.
    * param  string $SALT - holds the merchant salt key.
    * param  string $ENV - holds the env(enviroment).
    * param  string $_POST - holds the form data.
    *
    * ##Return values
    *   
    * - return array ApiResponse['status']== 1 successful.
    * - return array ApiResponse['status']== 0 error.
    *
    * @param string $_GET['apiname'] - holds the API name.
    * @param  string $MERCHANT_KEY - holds the merchant key.
    * @param  string $SALT - holds the merchant salt key.
    * @param  string $ENV - holds the env(enviroment).
    * @param  string $_POST - holds the form data.
    *
    * @return array ApiResponse['status']== 1 successful. 
    * @return array ApiResponse['status']== 0 error. 
    *
    */
if (!empty($_POST) && (sizeof($_POST) > 0)) {

    /*
        * There are three approch to call easebuzz API.
        *
        * 1. using hidden api_name which is $_POST from form.
        * 2. using pass api_name into URL.
        * 3. using extract html file name then based on file name call API.
        *
        */

    // first way
    // $apiname = trim(htmlentities($_POST['api_name'], ENT_QUOTES));

    // second way
    $apiname = trim(htmlentities($_GET['api_name'], ENT_QUOTES));

    // third way
    // $url_link = $_SERVER['HTTP_REFERER'];
    // $apiname = explode('.', ( end( explode( '/',$url_link) ) ) )[0];
    // $apiname = trim(htmlentities($apiname, ENT_QUOTES));

    /*
        * Based on API call change the Merchant key and salt key for testing(initiate payment).
        */
    $MERCHANT_KEY = $config['MERCHANT_KEY'];
    $SALT = $config['SALT'];
    //$ENV = "test";    // setup test enviroment (testpay.easebuzz.in).
    $ENV = $config['ENV'];   // setup production enviroment (pay.easebuzz.in).

    $easebuzzObj = new Easebuzz($MERCHANT_KEY, $SALT, $ENV);
    $txnid = substr(hash('sha256', mt_rand() . microtime()), 0, 20);
    $status = "pending";

    if ($apiname === "initiate_payment") {

        /*  Very Important Notes
            * 
            * Post Data should be below format.
            *
                Array ( [txnid] => T3SAT0B5OL [amount] => 100.0 [firstname] => jitendra [email] => test@gmail.com [phone] => 1231231235 [productinfo] => Laptop [surl] => http://localhost:3000/response.php [furl] => http://localhost:3000/response.php [udf1] => aaaa [udf2] => aa [udf3] => aaaa [udf4] => aaaa [udf5] => aaaa [address1] => aaaa [address2] => aaaa [city] => aaaa [state] => aaaa [country] => aaaa [zipcode] => 123123 ) 
            */

        $_POST['txnid'] = $txnid;

        // SAVE CONSENT DATA
        $consent1 = isset($_POST['consent1']) ? intval($_POST['consent1']) : 0;
        $consent2 = isset($_POST['consent2']) ? intval($_POST['consent2']) : 0;

        $invoice_ids = mysqli_real_escape_string($conn, $_POST['udf1']);
        $membership_id = mysqli_real_escape_string($conn, $_POST['udf2']);
        $amount = mysqli_real_escape_string($conn, $_POST['amount']);

        $consent_sql = "INSERT INTO payment_consent 
                    (txnid, membership_id, invoice_ids, amount, consent1, consent2) 
                    VALUES 
                    ('$txnid', '$membership_id', '$invoice_ids', '$amount', '$consent1', '$consent2')";

        mysqli_query($conn, $consent_sql);

        
        // Sanitize data for Easebuzz (remove special characters that often cause rejection)
        $_POST['firstname'] = preg_replace('/[^a-zA-Z ]/', '', $_POST['firstname']);
        $_POST['phone'] = preg_replace('/[^0-9]/', '', $_POST['phone']);
        // Ensure phone is exactly 10 digits
        if(strlen($_POST['phone']) > 10) $_POST['phone'] = substr($_POST['phone'], -10);
        $_POST['productinfo'] = preg_replace('/[^a-zA-Z0-9 ]/', '', $_POST['productinfo']);

        // save payment initialization
        $status_init = "pending";
        $p_txnid = mysqli_real_escape_string($conn, $_POST['txnid']);
        $p_amount = mysqli_real_escape_string($conn, $_POST['amount']);
        $p_name = mysqli_real_escape_string($conn, $_POST['firstname']);
        $p_email = mysqli_real_escape_string($conn, $_POST['email']);
        $p_phone = mysqli_real_escape_string($conn, $_POST['phone']);
        $p_info = mysqli_real_escape_string($conn, $_POST['productinfo']);
        
        $sql_pay = "INSERT INTO payments (txnid, amount, name, email, phone, productinfo, status) 
                    VALUES ('$p_txnid', '$p_amount', '$p_name', '$p_email', '$p_phone', '$p_info', '$status_init')";
        mysqli_query($conn, $sql_pay);

        $result = $easebuzzObj->initiatePaymentAPI($_POST);

        easebuzzAPIResponse($result);
    } else if ($apiname === "initiate_payment_iframe") {

        /*  Very Important Notes
            * 
            * Post Data should be below format.
            *
                Array ( [txnid] => T3SAT0B5OL [amount] => 100.0 [firstname] => jitendra [email] => test@gmail.com [phone] => 1231231235 [productinfo] => Laptop [surl] => http://localhost:3000/response.php [furl] => http://localhost:3000/response.php [udf1] => aaaa [udf2] => aa [udf3] => aaaa [udf4] => aaaa [udf5] => aaaa [address1] => aaaa [address2] => aaaa [city] => aaaa [state] => aaaa [country] => aaaa [zipcode] => 123123 ) 
            */

        $result = $easebuzzObj->initiatePaymentAPI($_POST);

        easebuzzAPIResponse($result);
    } else if ($apiname === "transaction") {

        /*  Very Important Notes
            * 
            * Post Data should be below format.
            *
                Array ( [txnid] => TZIF0SS24C [amount] => 1.03 [email] => test@gmail.com [phone] => 1231231235 )
            */
        $result = $easebuzzObj->transactionAPI($_POST);

        easebuzzAPIResponse($result);
    } else if ($apiname === "transaction_date" || $apiname === "transaction_date_api") {

        /*  Very Important Notes
            * 
            * Post Data should be below format.
            *
                Array ( [merchant_email] => jitendra@gmail.com [transaction_date] => 06-06-2018 )
            */
        $result = $easebuzzObj->transactionDateAPI($_POST);

        easebuzzAPIResponse($result);
    } else if ($apiname === "refund") {

        /*  Very Important Notes
            * 
            * Post Data should be below format.
            *
                Array ( [txnid] => ASD20088 [refund_amount] => 1.03 [phone] => 1231231235 [email] => test@gmail.com [amount] => 1.03 )
            */
        $result = $easebuzzObj->refundAPI($_POST);

        easebuzzAPIResponse($result);
    } else if ($apiname === "payout") {

        /*  Very Important Notes
            * 
            * Post Data should be below format.
            *
               Array ( [merchant_email] => jitendra@gmail.com [payout_date] => 08-06-2018 )
            */
        $result = $easebuzzObj->payoutAPI($_POST);

        easebuzzAPIResponse($result);
    } else {

        echo '<h1>You called wrong API, Pleae try again</h1>';
    }
} else {
    echo '<h1>Please fill all mandatory fields.</h1>';
}


/*
    *  Show All API Response except initiate Payment API
    */
function easebuzzAPIResponse($data)
{
    print_r($data);
}
