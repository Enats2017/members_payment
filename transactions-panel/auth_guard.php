<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['cms_admin_logged_in'])) {
    header('Location: ' . str_repeat('../', substr_count(str_replace($_SERVER['DOCUMENT_ROOT'], '', __FILE__), '/') - 1) . 'members-payment/transactions-panel/');
    exit;
}
