<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit;
}
require_once("api/db_connection.php");
$config = include('config/config.php');

$membership_id = $_SESSION['membership_id'];

// Fetch member details
$member_sql = "SELECT Title, Membername, Surname, Email, Mobile FROM tbl_member WHERE Membershipnumber = '$membership_id'";
$member_res = mysqli_query($conn, $member_sql);
$member_data = mysqli_fetch_assoc($member_res);

$display_name = trim(($member_data['Title'] ?? '') . ' ' . ($member_data['Membername'] ?? '') . ' ' . ($member_data['Surname'] ?? ''));
$member_email = !empty($member_data['Email']) ? $member_data['Email'] : 'member@rwitc.com';
$member_phone = !empty($member_data['Mobile']) ? $member_data['Mobile'] : 'Not Available';

// Fetch Pending Invoices
$pending_sql = "SELECT * FROM new_member_invoices WHERE Membership_number = '$membership_id' AND status = 0 AND delete_status = 0 ORDER BY year DESC";
$pending_res = mysqli_query($conn, $pending_sql);
$pending_invoices = [];
while ($row = mysqli_fetch_assoc($pending_res)) {
    $pending_invoices[] = $row;
}

// Fetch Paid Invoices
$paid_sql = "SELECT * FROM new_member_invoices WHERE Membership_number = '$membership_id' AND status = 1 AND delete_status = 0 ORDER BY receipt_date DESC";
$paid_res = mysqli_query($conn, $paid_sql);
$paid_invoices = [];
while ($row = mysqli_fetch_assoc($paid_res)) {
    $paid_invoices[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Member Dashboard | RWITC</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        :root {
            --primary: #0f172a;
            --accent: #eab308;
            --bg: #f3f4f6;
            --sidebar-w: 280px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            outline: none;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg);
            color: var(--primary);
            overflow-x: hidden;
            display: flex;
        }

        /* ── Sidebar ── */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--primary);
            height: 100vh;
            height: 100dvh;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            transition: 0.3s;
            display: flex;
            flex-direction: column;
            color: white;
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 2.5rem 2rem;
            text-align: center;
        }

        .sidebar-header img {
            width: 70px;
            background: white;
            padding: 10px;
            border-radius: 15px;
            margin-bottom: 1rem;
        }

        .sidebar-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .nav-links {
            flex: 1;
            padding: 0 1.5rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 1rem 1.5rem;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 12px;
            margin-bottom: 0.5rem;
            transition: 0.3s;
            font-weight: 500;
        }

        .nav-link:hover,
        .nav-link.active {
            background: rgba(255, 255, 255, 0.1);
            color: var(--accent);
        }

        .nav-link.active {
            background: rgba(234, 179, 8, 0.1);
            color: var(--accent);
            position: relative;
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 20px;
            background: var(--accent);
            border-radius: 0 4px 4px 0;
        }

        .logout-link {
            margin-top: auto;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding: 1.5rem;
            padding-bottom: calc(1.5rem + env(safe-area-inset-bottom));
        }

        /* ── Main Panel ── */
        .main-panel {
            flex: 1;
            margin-left: var(--sidebar-w);
            transition: 0.3s;
            width: 100%;
        }

        .top-bar {
            height: 80px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .menu-btn {
            display: none;
            font-size: 1.5rem;
            cursor: pointer;
        }

        .user-meta {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-text {
            text-align: right;
        }

        .user-text .name {
            font-weight: 600;
            display: block;
        }

        .user-text .id {
            font-size: 0.85rem;
            color: #64748b;
        }

        .user-img {
            width: 45px;
            height: 45px;
            background: #f1f5f9;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: var(--primary);
            border: 2px solid #e2e8f0;
        }

        .container {
            padding: 1.3rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .view-section {
            padding: 0 2.5rem 2.5rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            margin-bottom: 2rem;
            color:#334155;
        }

        .section-title h1 {
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
            color:#334155;
        }

        .section-title p {
            color: #64748b;
        }

        /* ── INVOICE CARDS ── */
        .invoice-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 20px;
            position: relative;
            transition: 0.3s;
        }

        .invoice-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .invoice-card.selected {
            border-color: var(--accent);
            background: #fffef5;
        }

        /* Improved Selection Checkbox (Classic Square Style) */
        .selection-check {
            width: 32px;
            height: 32px;
            border: 2px solid #94a3b8;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            background: #fff;
            flex-shrink: 0;
            color: transparent;
            font-size: 1.1rem;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .invoice-card:hover .selection-check {
            border-color: var(--accent);
        }

        .selected .selection-check {
            background: #2563eb;
            border-color: #2563eb;
            color: white;
            transform: scale(1.1);
        }

        .card-info {
            flex: 1;
            min-width: 200px;
        }

        .card-info .fy {
            background: #f1f5f9;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #475569;
            display: inline-block;
            margin-bottom: 10px;
        }

        .card-info h3 {
            font-size: 1.25rem;
            margin-bottom: 5px;
        }

        .card-info .inv-id {
            color: #94a3b8;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .card-amount {
            text-align: right;
            padding-right: 20px;
        }

        .card-amount .lbl {
            font-size: 0.8rem;
            color: #94a3b8;
            font-weight: 600;
            display: block;
            text-transform: uppercase;
        }

        .card-amount .val {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--primary);
        }

        .card-actions {
            display: flex;
            gap: 10px;
            flex-shrink: 0;
        }

        .btn {
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 700;
            font-size: 0.95rem;
            cursor: pointer;
            transition: 0.3s;
            border: none;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .btn-view {
            background: #f8fafc;
            color: #1a2744;
            border: 1px solid #e2e8f0;
        }

        .btn-view:hover {
            background: #f1f5f9;
        }

        .btn-pay {
            background: var(--primary);
            color: white;
        }

        .btn-pay:hover {
            background: #1e293b;
            transform: scale(1.02);
        }

        .btn-receipt {
            background: var(--accent);
            color: var(--primary);
        }

        /* ── Floating Action Bar ── */
        .bottom-action-bar {
            position: fixed;
            bottom: 15px;
            left: 50%;
            transform: translateX(-50%) translateY(100px);
            background: var(--primary);
            color: white;
            padding: 1.2rem 2rem;
            border-radius: 100px;
            display: flex;
            align-items: center;
            gap: 2rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            z-index: 1100;
            transition: transform 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            max-width: 90%;
            width: fit-content;
        }

        .bottom-action-bar.visible {
            transform: translateX(-50%) translateY(0);
        }

        .selection-stats {
            display: flex;
            align-items: center;
            gap: 15px;
            white-space: nowrap;
        }

        .stat-badge {
            background: var(--accent);
            color: var(--primary);
            padding: 4px 15px;
            border-radius: 50px;
            font-weight: 800;
            font-size: 1rem;
        }

        .stat-total {
            font-size: 1.2rem;
            font-weight: 600;
        }

        .btn-checkout {
            background: white;
            color: var(--primary);
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-checkout:hover {
            background: var(--accent);
        }

        /* ── Mobile ── */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-panel {
                margin-left: 0;
            }

            .menu-btn {
                display: block;
            }
        }

        @media (max-width: 768px) {
            .top-bar {
                padding: 0 1rem;
                height: 70px;
            }

            .selection-stats {
                flex-wrap: nowrap;
                overflow: hidden;
            }

            .consent-modal-sheet {
                padding: 16px;
            }

            .consent-text {
                font-size: 12px;
            }

            .top-bar {
                gap: 85px;
            }

            .header-name {
                flex: 1;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .stat-total {
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                max-width: 140px;
            }

            .view-section {
                padding: 0 1rem 1.5rem;
            }

            /* .view-section .section-title {
                padding-top: 1.5rem;
            } */

            .header-name {
                font-size: 0.9rem;
                font-weight: 700;
            }

            .user-text {
                display: none;
            }

            .container {
                padding: 1.5rem 1rem;
            }

            .invoice-card {
                flex-direction: column;
                align-items: stretch;
                padding: 1.3rem;
                padding-top: 3.5rem;
                gap: 10px;
            }

            .selection-check {
                position: absolute;
                top: 1rem;
                left: 1rem;
            }

            .card-info h3 {
                font-size: 1.1rem;
            }

            .card-amount {
                text-align: left;
                padding: 0.5rem 0;
            }

            .card-amount .val {
                font-size: 1.5rem;
            }

            .card-actions {
                flex-direction: row;
                flex-wrap: wrap;
                gap: 8px;
            }

            .btn {
                flex: 1;
                padding: 10px;
                font-size: 0.85rem;
                justify-content: center;
            }

            .bottom-action-bar {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
                padding: 0.8rem 1.2rem;
                gap: 0.5rem;
                border-radius: 15px;
                width: calc(100% - 1.5rem);
                bottom: 1rem;
            }

            .selection-stats {
                gap: 8px;
            }

            .stat-badge {
                padding: 2px 10px;
                font-size: 0.9rem;
            }

            .stat-total {
                font-size: 0.9rem;
            }

            .btn-checkout {
                width: auto;
                padding: 8px 15px;
                font-size: 0.85rem;
            }
        }

        .view-section {
            display: none;
            animation: fadeIn 0.4s ease-out;
        }

        .view-section.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
            z-index: 999;
            display: none;
        }

        .overlay.active {
            display: block;
        }

        /* ===== CONSENT MODAL (CENTER POPUP) ===== */

        .consent-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(5px);

            display: flex;
            align-items: center;
            /* center vertically */
            justify-content: center;
            /* center horizontally */

            z-index: 2000;

            opacity: 0;
            pointer-events: none;
            transition: 0.3s ease;
        }

        .consent-modal-backdrop.open {
            opacity: 1;
            pointer-events: auto;
        }

        /* MODAL BOX */
        .consent-modal-sheet {
            width: 90%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 20px;
            padding: 22px;

            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);

            animation: scaleIn 0.25s ease;
        }

        /* POP ANIMATION */
        @keyframes scaleIn {
            from {
                transform: scale(0.9);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .consent-drag-handle {
            width: 45px;
            height: 5px;
            background: #e2e8f0;
            border-radius: 10px;
            margin: 0 auto 15px;
        }

        /* HEADER */
        .consent-modal-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }

        .consent-modal-icon {
            width: 40px;
            height: 40px;
            background: #f1f5f9;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0f172a;
        }

        /* CONSENT BOX */
        .consent-box {
            background: #f8fafc;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: 0.2s;
        }

        .consent-box:hover {
            background: #f1f5f9;
        }

        .consent-box label {
            display: flex;
            gap: 10px;
            cursor: pointer;
        }

        .consent-box input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-top: 3px;
            cursor: pointer;
        }

        .consent-text {
            font-size: 13px;
            line-height: 1.5;
            color: #334155;
        }

        .consent-modal-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 18px;
            gap: 10px;
        }

        .btn-consent-cancel {
            flex: 1;
            background: #e2e8f0;
            border: none;
            padding: 10px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-consent-cancel:hover {
            background: #cbd5f5;
        }

        .btn-consent-pay {
            flex: 1;
            background: #0f172a;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-consent-pay:hover {
            background: #1e293b;
        }

        .btn-consent-pay:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .fa-spin {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            100% {
                transform: rotate(360deg);
            }
        }

        /* ── Payment Processing Overlay ── */
        .payment-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.96);
            z-index: 9999;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2rem;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .payment-overlay.visible {
            opacity: 1;
            pointer-events: auto;
        }

        .pay-spinner {
            width: 64px;
            height: 64px;
            border: 3px solid rgba(234, 179, 8, 0.2);
            border-top-color: #eab308;
            border-radius: 50%;
            animation: spin 0.9s linear infinite;
        }

        .pay-overlay-text {
            text-align: center;
        }

        .pay-overlay-text .pay-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: white;
        }

        .pay-overlay-text .pay-sub {
            font-size: 0.9rem;
            color: #94a3b8;
        }

        .pay-overlay-dots span {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #eab308;
            margin: 0 4px;
            animation: dot-bounce 1.4s infinite ease-in-out;
        }

        .pay-overlay-dots span:nth-child(1) {
            animation-delay: 0s;
        }

        .pay-overlay-dots span:nth-child(2) {
            animation-delay: 0.2s;
        }

        .pay-overlay-dots span:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes dot-bounce {

            0%,
            80%,
            100% {
                transform: scale(0.6);
                opacity: 0.4;
            }

            40% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .pay-overlay-amount {
            background: rgba(234, 179, 8, 0.1);
            border: 1px solid rgba(234, 179, 8, 0.3);
            border-radius: 16px;
            padding: 14px 32px;
            text-align: center;
        }

        .pay-overlay-amount .lbl {
            font-size: 0.75rem;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: block;
            margin-bottom: 4px;
        }

        .pay-overlay-amount .amt {
            font-size: 2rem;
            font-weight: 800;
            color: #eab308;
        }

        @media (max-width: 480px) {
            .invoice-card .val {
                font-size: 1.3rem;
            }
        }

        @media (max-width: 768px) {
            .section-title h1 {
                font-size: 1.5rem;
            }
        }
        /* ── Pagination ── */
        .pagination {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: 1.5rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
            padding: 0 4px;
        }

        .page-btn {
            min-width: 38px;
            height: 38px;
            padding: 0 10px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: white;
            color: #334155;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Outfit', sans-serif;
        }

        .page-btn:hover:not(:disabled) {
            background: #f1f5f9;
            border-color: #cbd5e1;
        }

        .page-btn.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        .page-btn:disabled {
            opacity: 0.35;
            cursor: not-allowed;
        }

        .page-info {
            font-size: 0.82rem;
            color: #94a3b8;
            font-weight: 500;
            white-space: nowrap;
            padding: 0 4px;
        }

        @media (max-width: 768px) {
            .pagination {
                gap: 5px;
                margin-top: 1rem;
                justify-content: center;
            }

            .page-btn {
                min-width: 34px;
                height: 34px;
                font-size: 0.82rem;
                border-radius: 8px;
            }

            .page-info {
                width: 100%;
                text-align: right;
                margin-top: 4px;
                font-size: 0.78rem;
            }
        }
    </style>
</head>

<body>
    <div class="overlay" id="overlay" onclick="toggleMenu()"></div>

    <!-- Hidden Payment Form -->
    <form id="paymentForm" method="POST" action="easebuzz.php?api_name=initiate_payment">
        <input type="hidden" name="txnid" id="txnid">
        <input type="hidden" name="amount" id="amount">
        <input type="hidden" name="firstname" value="<?php echo htmlspecialchars($member_data['Membername']); ?>">
        <input type="hidden" name="email" value="<?php echo htmlspecialchars($member_email); ?>">
        <input type="hidden" name="phone" value="<?php echo htmlspecialchars($member_phone); ?>">
        <input type="hidden" name="productinfo" id="productinfo">
        <input type="hidden" name="udf1" id="udf1"> <!-- Invoice IDs -->
        <input type="hidden" name="udf2" id="udf2"> <!-- Membership Number -->
        <input type="hidden" name="surl" value="<?php echo $config['BASE_URL']; ?>response.php">
        <input type="hidden" name="furl" value="<?php echo $config['BASE_URL']; ?>response.php">

        <input type="hidden" name="consent1" id="consent1_val">
        <input type="hidden" name="consent2" id="consent2_val">
    </form>

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <img src="./assets/images/logo.png" alt="RWITC" />
            <h2>RWITC</h2>
        </div>
        <nav class="nav-links">
            <div class="nav-link active" id="nav-pending" onclick="switchView('pending')">
                <i class="fa-solid fa-list-check"></i>
                <span>Pending Invoices</span>
            </div>
            <div class="nav-link" id="nav-paid" onclick="switchView('paid')">
                <i class="fa-solid fa-clock-rotate-left"></i>
                <span>Payment History</span>
            </div>
            <div class="nav-link" id="nav-contact" onclick="switchView('contact')">
                <i class="fa-solid fa-location-dot"></i>
                <span>Contact Us</span>
            </div>
            <div class="nav-link" id="nav-refund" onclick="switchView('refund')">
                <i class="fa-solid fa-rotate-left"></i>
                <span>Refund Policy</span>
            </div>
            <div class="nav-link" id="nav-terms" onclick="switchView('terms')">
                <i class="fa-solid fa-file-lines"></i>
                <span>Terms &amp; Conditions</span>
            </div>
        </nav>
        <div class="logout-link">
            <a href="api/logout.php" class="nav-link" style="color: #fca5a5;">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Logout</span>
            </a>
        </div>
    </aside>

    <div class="main-panel">
        <div class="top-bar">
            <div class="menu-btn" onclick="toggleMenu()">
                <i class="fa-solid fa-bars"></i>
            </div>
            <div class="header-name">Member Portal</div>
            <div class="user-meta">
                <div class="user-text">
                    <span class="name"><?php echo htmlspecialchars($display_name); ?></span>
                    <span class="id">ID: <?php echo htmlspecialchars($membership_id); ?></span>
                </div>
                <div class="user-img">
                    <?php echo substr($member_data['Membername'] ?? 'M', 0, 1) . substr($member_data['Surname'] ?? 'B', 0, 1); ?>
                </div>
            </div>
        </div>

        <div class="container">
            <!-- Pending View -->
            <section id="pending-section" class="view-section active">
                <div class="section-title">
                    <h1>Pending Invoices</h1>
                    <p>Select invoices to proceed with secure online payment.</p>
                </div>

                <div class="invoice-list">
                    <?php if (empty($pending_invoices)): ?>
                        <div style="text-align: center; padding: 4rem; color: #94a3b8;">
                            <i class="fa-solid fa-file-circle-check" style="font-size: 4rem; opacity: 0.2; display: block; margin-bottom: 20px;"></i>
                            <h3>No pending payments</h3>
                            <p>All your subscriptions are up-to-date.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($pending_invoices as $invoice): 
                            $year = $invoice['year'];
                            $year_fin = $year . '-' . ($year+1);
                            ?>
                            <div class="invoice-card" id="card-<?php echo $invoice['id']; ?>">
                                <div class="selection-check" onclick="toggleSelection(<?php echo $invoice['id']; ?>, <?php echo $invoice['Amount']; ?>)">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                                <div class="card-info">
                                    <!-- <span class="fy">Year: <?php echo htmlspecialchars($invoice['year']); ?></span> -->
                                    <span class="fy">Year: <?php echo htmlspecialchars($year_fin); ?></span>
                                    <!-- <h3>Annual Charges as per Article 24A of the Articles of Association</h3> -->
                                    <h3 style="font-size:1.05rem;font-weight:600;color:#334155;letter-spacing:0.2px;">
                                        Annual Charges as per Article 24A of the Articles of Association
                                    </h3>
                                    <span class="inv-id">INV NO: #<?php echo htmlspecialchars($invoice['Invoice_Id']); ?></span>
                                </div>
                                <!-- <div class="card-amount">
                                    <span class="lbl">Amount</span>
                                    <div class="val">₹1.00</div>
                                </div> -->
                                 <div class="card-amount">
                                    <span class="lbl">Amount</span>
                                    <div class="val">₹<?php echo number_format($invoice['Amount'], 2); ?></div>
                                </div>
                                <div class="card-actions">
                                    <a href="print_invoice.php?invId=<?php echo $invoice['Invoice_Id']; ?>" class="btn btn-view">
                                        <i class="fa-regular fa-file-pdf"></i> View
                                    </a>
                                    <button class="btn btn-pay" onclick="handlePay(<?php echo $invoice['id']; ?>, <?php echo $invoice['Amount']; ?>)">
                                        Pay Now
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <div class="pagination" id="pending-pagination"></div>
                </div>
            </section>

            <!-- Paid View -->
            <section id="paid-section" class="view-section">
                <div class="section-title">
                    <h1>Payment History</h1>
                    <p>Download receipts and view details of your previous payments.</p>
                </div>

                <div class="invoice-list">
                    <?php if (empty($paid_invoices)): ?>
                        <div style="text-align: center; padding: 4rem; color: #94a3b8;">
                            <i class="fa-solid fa-folder-open" style="font-size: 4rem; opacity: 0.2; display: block; margin-bottom: 20px;"></i>
                            <h3>No payment history</h3>
                            <p>Your successful payments will appear here.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($paid_invoices as $invoice): 
                            $yearpinv = $invoice['year'];
                            $year_finpinv = $yearpinv . '-' . ($yearpinv+1);
                            ?>
                            <div class="invoice-card" style="max-width:650px; padding: 0.9rem 1.2rem; gap: 12px;">
                                <div class="card-info" style="margin-left: 0;">
                                    <!-- <span class="fy">Year: <?php echo htmlspecialchars($invoice['year']); ?></span> -->
                                    <span class="fy">Year: <?php echo htmlspecialchars($year_finpinv); ?></span>
                                    <!-- <h3>Annual Charges as per Article 24A of the Articles of Association</h3> -->
                                    <h3 style="font-size:0.85rem;font-weight:600;color:#334155;letter-spacing:0.2px;">
                                        Annual Charges as per Article 24A of the Articles of Association
                                    </h3>
                                    <div style="color: #10b981; font-weight: 600; font-size: 0.8rem; display: flex; align-items: center; gap: 6px;">
                                        <i class="fa-solid fa-circle-check"></i>
                                        Paid on <?php echo date('d M Y', strtotime($invoice['receipt_date'])); ?>
                                    </div>
                                </div>
                                <div class="card-amount" style="padding-right:10px;">
                                    <span class="lbl" style="font-size:0.72rem;">Total Paid</span>
                                    <div class="val" style="color:#10b981;font-size:1.2rem;font-weight:700;">₹<?php echo number_format($invoice['Amount'], 2); ?></div>
                                </div>
                                <div class="card-actions">
                                    <a href="print_invoice.php?invId=<?php echo $invoice['Invoice_Id']; ?>" class="btn btn-view" style="padding:7px 12px;font-size:0.78rem;border-radius:8px;gap:6px;">
                                        Invoice
                                    </a>
                                    <a href="print_receipt.php?receipt_id=<?php echo $invoice['receipt_id']; ?>&Membership_number=<?php echo $membership_id; ?>&Category=<?php echo $invoice['Category']; ?>&invId=<?php echo $invoice['Invoice_Id']; ?>" class="btn btn-receipt" style="padding:7px 12px;font-size:0.78rem;border-radius:8px;gap:6px;">
                                        <i class="fa-solid fa-receipt"></i> Receipt
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <div class="pagination" id="paid-pagination"></div>
                </div>
            </section>
        </div>

        <!-- Contact Us -->
        <section id="contact-section" class="view-section">
            <div class="section-title">
                <h1>Contact Us</h1>
                <p>If you have any queries, concerns, or require assistance regarding membership, payments, refunds, or services, please feel free to contact us using the details below.</p>
            </div>

            <!-- Main Contact Card -->
            <div style="background:white;border-radius:20px;border:1px solid #e2e8f0;padding:28px;margin-bottom:16px;">
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:22px;">
                    <div style="width:42px;height:42px;border-radius:12px;background:#fef3c7;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fa-solid fa-building-columns" style="color:#92400e;font-size:16px;"></i>
                    </div>
                    <div>
                        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#64748b;">Registered Office</div>
                        <div style="font-size:16px;font-weight:700;color:#0f172a;margin-top:2px;">RWITC – Royal Western India Turf Club Ltd.</div>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,220px),1fr));gap:20px;">

                    <!-- Address -->
                    <div style="display:flex;gap:14px;align-items:flex-start;">
                        <div style="width:38px;height:38px;border-radius:10px;background:#fef3c7;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fa-solid fa-location-dot" style="color:#92400e;font-size:14px;"></i>
                        </div>
                        <div>
                            <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#94a3b8;margin-bottom:5px;">Address</div>
                            <div style="font-size:14px;color:#334155;line-height:1.75;">Race Course, K.K. Marg,<br>Mahalakshmi, Mumbai City,<br>Maharashtra – 400034</div>
                        </div>
                    </div>

                    <!-- Email -->
                    <div style="display:flex;gap:14px;align-items:flex-start;">
                        <div style="width:38px;height:38px;border-radius:10px;background:#dbeafe;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fa-solid fa-envelope" style="color:#1e40af;font-size:14px;"></i>
                        </div>
                        <div>
                            <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#94a3b8;margin-bottom:5px;">Email</div>
                            <a href="mailto:adm@rwitc.com" style="font-size:14px;color:#0f172a;font-weight:700;text-decoration:none;">adm@rwitc.com</a>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div style="display:flex;gap:14px;align-items:flex-start;">
                        <div style="width:38px;height:38px;border-radius:10px;background:#dcfce7;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fa-solid fa-phone" style="color:#166534;font-size:14px;"></i>
                        </div>
                        <div>
                            <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#94a3b8;margin-bottom:5px;">Phone</div>
                            <div style="font-size:14px;color:#0f172a;font-weight:700;">022 – 62670100</div>
                            <div style="font-size:13px;color:#64748b;margin-top:2px;"><span style="font-weight:600;">Ext:</span> 117 / 119 (Adm Department)</div>
                        </div>
                    </div>

                    <!-- Working Hours -->
                    <div style="display:flex;gap:14px;align-items:flex-start;">
                        <div style="width:38px;height:38px;border-radius:10px;background:#f3e8ff;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fa-solid fa-clock" style="color:#7e22ce;font-size:14px;"></i>
                        </div>
                        <div>
                            <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#94a3b8;margin-bottom:5px;">Working Hours</div>
                            <div style="font-size:14px;color:#334155;line-height:1.75;">
                                <span style="font-weight:600;">Mon – Sat:</span> 9:30 am – 5:30 pm<br>
                                <span style="color:#ef4444;font-weight:600;">Sun &amp; Public Holidays:</span> Closed
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- For Specific Queries -->
            <div style="background:white;border-radius:20px;border:1px solid #e2e8f0;padding:28px;margin-bottom:16px;">
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;">
                    <div style="width:42px;height:42px;border-radius:12px;background:#e0f2fe;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fa-solid fa-circle-question" style="color:#0369a1;font-size:16px;"></i>
                    </div>
                    <div style="font-size:15px;font-weight:700;color:#0f172a;">For Specific Queries</div>
                </div>

                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,200px),1fr));gap:12px;">
                    <?php
                    $query_types = [
                        ['fa-id-card',     '#fef3c7', '#92400e', 'Membership &amp; Registration'],
                        ['fa-receipt',     '#dbeafe', '#1e40af', 'Accounts &amp; Payments'],
                        ['fa-rotate-left', '#dcfce7', '#166534', 'Refund &amp; Billing Queries'],
                        ['fa-headset',     '#f3e8ff', '#7e22ce', 'Technical Support'],
                    ];
                    foreach ($query_types as $q): ?>
                        <div style="background:#f8fafc;border-radius:14px;padding:16px;display:flex;align-items:center;gap:12px;">
                            <div style="width:36px;height:36px;border-radius:10px;background:<?php echo $q[1]; ?>;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="fa-solid <?php echo $q[0]; ?>" style="color:<?php echo $q[2]; ?>;font-size:14px;"></i>
                            </div>
                            <div>
                                <div style="font-size:13px;font-weight:600;color:#334155;margin-bottom:3px;"><?php echo $q[3]; ?></div>
                                <a href="mailto:adm@rwitc.com" style="font-size:12px;color:#2563eb;font-weight:600;text-decoration:none;">adm@rwitc.com</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Response Timeline -->
            <div style="background:white;border-radius:20px;border:1px solid #e2e8f0;padding:28px;">
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;">
                    <div style="width:42px;height:42px;border-radius:12px;background:#fef9c3;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fa-solid fa-stopwatch" style="color:#854d0e;font-size:16px;"></i>
                    </div>
                    <div style="font-size:15px;font-weight:700;color:#0f172a;">Response Timeline</div>
                </div>

                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,220px),1fr));gap:12px;margin-bottom:20px;">
                    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:14px;padding:18px;">
                        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#16a34a;margin-bottom:6px;">General Queries</div>
                        <div style="font-size:20px;font-weight:800;color:#0f172a;">2–3</div>
                        <div style="font-size:13px;color:#64748b;margin-top:2px;">working days</div>
                    </div>
                    <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:14px;padding:18px;">
                        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#2563eb;margin-bottom:6px;">Payment / Refund Queries</div>
                        <div style="font-size:20px;font-weight:800;color:#0f172a;">5–7</div>
                        <div style="font-size:13px;color:#64748b;margin-top:2px;">working days</div>
                    </div>
                </div>

                <div style="background:#f8fafc;border-radius:12px;padding:14px 18px;display:flex;align-items:center;gap:12px;">
                    <i class="fa-solid fa-circle-check" style="color:#16a34a;font-size:16px;flex-shrink:0;"></i>
                    <p style="font-size:13px;color:#475569;margin:0;line-height:1.6;">We are committed to addressing your queries promptly and ensuring a smooth experience.</p>
                </div>
            </div>
        </section>

        <!-- Refund Policy -->
        <section id="refund-section" class="view-section">
            <div class="section-title">
                <h1>Refund, Cancellation, Privacy & Payment Policy</h1>
                <p>Applicable for membership payments only.</p>
            </div>
            <?php
            $refund_items = [

                [
                    "Introduction",
                    "This Policy governs online payments, cancellations, refunds, and data handling for <b>membership-related services only</b> offered by <strong>[Royal Western India Turf Club Ltd]</strong> (&ldquo;Club&rdquo;, &ldquo;We&rdquo;, &ldquo;Us&rdquo;, &ldquo;Our&rdquo;).<br><br>
                    All payments are processed through <strong>Easebuzz Payment Gateway</strong>, and this Policy incorporates mandatory clauses required for onboarding and compliance.<br><br>
                    <em>Effective Date: 01-04-2026 &nbsp;|&nbsp; Last Updated: 16-04-2026</em>"
                ],

                [
                    "Scope (Membership Only)",
                    "The online payment facility is strictly limited to:
                    <ul style='padding-left:18px;margin-top:8px;'>
                    <li>Annual Membership Subscription Fees</li>
                    <li>Approved Miscellaneous Membership Charges</li>
                    <li>The outstanding payment ledger shall be displayed on the payment page. Payments are required to be made in full, and no partial payments will be allowed against the selected transactions.</li>
                    </ul>
                    <br><strong>Note:</strong> This payment facility does <b/>not</b> cover any betting, wagering, or speculative transactions."
                ],

                [
                    "Payment Terms (Easebuzz Compliance)",
                    "<ul style='padding-left:18px;'>
                    <li>Payments are accepted through authorized modes (Net Banking, UPI, and Debit/Credit Cards) via Easebuzz.</li>
                    <li>The Club does <b>not store card/banking details</b> on its servers.</li>
                    <li>All transactions are processed through secure, PCI-DSS compliant systems of Easebuzz.</li>
                    <li>Upon successful payment, a confirmation receipt will be generated.</li>
                    </ul>
                    <br><strong>3.1 Transaction Failure</strong>
                    <ul style='padding-left:18px;margin-top:8px;'>
                    <li>In case of payment failure but amount deduction, the amount will be auto-reversed by the bank/payment gateway within <strong>5&ndash;7 working days</strong>.</li>
                    <li>Users are advised to check with their bank before raising a complaint.</li>
                    </ul>"
                ],

                [
                    "Refund Policy (Revised – RWITC Process)",
                    "<strong>4.1 Refund Eligibility</strong><br>
                    Refunds may be considered only for valid cases such as:
                    <ul style='padding-left:18px;margin-top:8px;'>
                    <li>Duplicate or excess payment</li>
                    <li>Incorrect invoice or billing error</li>
                    <li>Any other valid reasons as approved by the Club</li>
                    </ul>

                    <br><strong>4.2 Refund Request Process</strong>
                    <ul style='padding-left:18px;margin-top:8px;'>
                    <li>Members must <b>contact the Admin Department</b> or submit a request via registered email.</li>
                    <li>All refund requests will be subject to <b>verification and approval</b> by the Club.</li>
                    </ul>

                    <br><strong>4.3 Mode of Refund (Mandatory Clause)</strong>
                    <ul style='padding-left:18px;margin-top:8px;'>
                    <li><strong>All refunds shall be processed only through RWITC accounts</strong>.</li>
                    <li>Refunds will be issued <strong>only by cheque</strong> in the name of the member.</li>
                    <li>No refunds will be processed through the payment gateway or original payment mode.</li>
                    </ul>

                    <br><strong>4.4 Processing Timeline</strong>
                    <ul style='padding-left:18px;margin-top:8px;'>
                    <li>Approved refunds will be processed by Club within <strong>15 working days</strong> from the date of approval.</li>
                    </ul>

                    <br><strong>4.5 Non-Refundable Components</strong>
                    <ul style='padding-left:18px;margin-top:8px;'>
                    <li>Services already availed</li>
                    <li>Administrative or processing charges</li>
                    <li>Payment gateway charges (if applicable)</li>
                    </ul>

                    <br><strong>4.6 Easebuzz Disclaimer (Updated)</strong>
                    <ul style='padding-left:18px;margin-top:8px;'>
                    <li>Since refunds are handled directly by the Club (offline via cheque), Easebuzz shall not be responsible for refund processing timelines or disputes related to refunds.</li>
                    </ul>"
                ],

                [
                    "GST Compliance",
                    "<ul style='padding-left:18px;'>
                    <li>All membership fees are subject to GST as applicable.</li>
                    <li>GST-compliant invoices will be issued for all transactions.</li>
                    <li>Refund-related tax adjustments if any, will be handled as per statutory provisions.</li>
                    </ul>"
                ],

                [
                    "Privacy Policy (IT Act + Easebuzz Requirement)",
                    "<strong>6.1 Data Collection</strong><br>
                    We collect necessary information including:
                    <ul style='padding-left:18px;margin-top:8px;'>
                    <li>Name, contact details, address</li>
                    <li>Membership details</li>
                    <li>Transaction details</li>
                    </ul>

                    <br><strong>6.2 Payment Data</strong>
                    <ul style='padding-left:18px;margin-top:8px;'>
                    <li>Payment information is securely processed by Easebuzz.</li>
                    <li>The Club does not store sensitive financial data.</li>
                    </ul>

                    <br><strong>6.3 Usage of Information</strong>
                    <ul style='padding-left:18px;margin-top:8px;'>
                    <li>Processing membership payments</li>
                    <li>Issuing invoices and receipts</li>
                    <li>Customer support and communication</li>
                    <li>Legal and regulatory compliance</li>
                    </ul>

                    <br><strong>6.4 Data Security</strong>
                    <ul style='padding-left:18px;margin-top:8px;'>
                    <li>Industry-standard security measures are implemented</li>
                    <li>Access controls and encryption are enforced</li>
                    <li>Compliance with IT Act, 2000 and applicable rules</li>
                    </ul>

                    <br><strong>6.5 Data Sharing</strong><br>
                    Information may be shared with:
                    <ul style='padding-left:18px;margin-top:8px;'>
                    <li>Easebuzz (for payment processing)</li>
                    <li>Regulatory authorities (if required by law)</li>
                    <li>Auditors/compliance entities</li>
                    </ul>"
                ],

                [
                    "Prohibited Transactions (Easebuzz Mandatory)",
                    "The payment facility shall not be used for:
                    <ul style='padding-left:18px;margin-top:8px;'>
                    <li>Any betting, gambling, or wagering activity</li>
                    <li>Illegal or unauthorized transactions</li>
                    <li>Activities violating Indian laws or regulations</li>
                    </ul>
                    <br>Any violation may result in reporting to authorities of the Club."
                ],

                [
                    "Limitation of Liability",
                    "<ul style='padding-left:18px;'>
                    <li>The Club shall not be liable for transaction failures due to:
                    <ul style='padding-left:18px;margin-top:6px;'>
                    <li>Internet issues</li>
                    <li>Payment gateway downtime</li>
                    <li>Banking system errors</li>
                    </ul>
                    </li>
                    <li style='margin-top:8px;'>Easebuzz acts only as a payment facilitator and is not responsible for disputes between the Club and members.</li>
                    </ul>"
                ],

                [
                    "Chargeback & Dispute Handling (Easebuzz Mandatory)",
                    "<ul style='padding-left:18px;'>
                    <li>Members must first contact the Club/Admin Department for any payment-related issue or refund request.</li>
                    <li>Initiating a <b>chargeback without prior intimation</b> may lead to strict action, including restriction of services and other measures as deemed appropriate by the Club.</li>
                    <li>The Club reserves the right to:
                    <ul style='padding-left:18px;margin-top:6px;'>
                    <li>Submit transaction details to banks/payment gateway</li>
                    <li>Contest chargebacks where services have been duly provided</li>
                    </ul>
                    </li>
                    <li style='margin-top:8px;'>Any fraudulent chargeback attempts may lead to legal action.</li>
                    </ul>"
                ],

                [
                    "Compliance with Laws",
                    "This Policy complies with:
                    <ul style='padding-left:18px;margin-top:8px;'>
                    <li>Information Technology Act, 2000</li>
                    <li>GST Laws of India</li>
                    <li>RBI Guidelines on Digital Payments</li>
                    <li>Easebuzz Payment Gateway Terms</li>
                    </ul>"
                ],

                [
                    "Jurisdiction",
                    "All disputes shall be subject to jurisdiction of courts located in: <strong>[Mumbai, Maharashtra]</strong>"
                ],

                [
                    "Contact Information",
                    "<strong>Royal Western India Turf Club Ltd</strong><br><br>
                    <table style='border-collapse:collapse;font-size:14px;'>
                    <tr><td style='padding:3px 12px 3px 0;color:#64748b;font-weight:600;'>GSTIN</td><td>: 27AABCR8519H1Z6</td></tr>
                    <tr><td style='padding:3px 12px 3px 0;color:#64748b;font-weight:600;'>Address</td><td>: Race Course, K.K. Marg, Mahalakshmi,<br>&nbsp;&nbsp;&nbsp;Mumbai City, Maharashtra – 400034</td></tr>
                    <tr><td style='padding:3px 12px 3px 0;color:#64748b;font-weight:600;'>Email</td><td>: <a href='mailto:adm@rwitc.com' style='color:#0f172a;font-weight:700;'>adm@rwitc.com</a></td></tr>
                    <tr><td style='padding:3px 12px 3px 0;color:#64748b;font-weight:600;'>Phone</td><td>: 022 &ndash; 62670100<br>&nbsp;&nbsp;&nbsp;Ext (Adm Department): 117 / 119</td></tr>
                    </table>"
                ],

                [
                    "Declaration",
                    "By proceeding with payment, the user confirms that:
                    <ul style='padding-left:18px;margin-top:8px;'>
                    <li>They have read and agreed to this Policy</li>
                    <li>The transaction is for legitimate membership purposes only</li>
                    <li>They will comply with all applicable laws and regulations</li>
                    </ul>"
                ],

                [
                    "Disclaimer",
                    "This Policy is aligned with Easebuzz onboarding requirements and Indian regulatory compliance. In case of any conflict, applicable laws shall prevail."
                ]

            ];
            foreach ($refund_items as $i => $item): ?>
                <div style="background:white;border-radius:20px;border:1px solid #e2e8f0;margin-bottom:12px;overflow:hidden;">
                    <div style="display:flex;align-items:center;gap:14px;padding:18px 22px;cursor:pointer;" onclick="this.nextElementSibling.style.display=this.nextElementSibling.style.display==='none'?'block':'none'">
                        <div style="width:30px;height:30px;border-radius:8px;background:#0f172a;color:#eab308;font-size:13px;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><?php echo $i + 1; ?></div>
                        <div style="font-size:15px;font-weight:700;color:#0f172a;flex:1;"><?php echo $item[0]; ?></div>
                        <i class="fa-solid fa-chevron-down" style="color:#94a3b8;font-size:13px;"></i>
                    </div>
                    <div style="display:none;padding:0 22px 18px 66px;font-size:14px;color:#475569;line-height:1.85;"><?php echo $item[1]; ?></div>
                </div>
            <?php endforeach; ?>
        </section>

        <!-- Terms & Conditions -->
        <section id="terms-section" class="view-section">
            <div class="section-title">
                <h1>Terms &amp; Conditions for Use of Online Payment Gateway</h1>
                <p>For membership payments processed via Easebuzz payment gateway.</p>
            </div>
            <?php
            $terms_items = [

                [
                    "Introduction",
                    "These Terms &amp; Conditions (&ldquo;Terms&rdquo;) govern the use of the online payment gateway facility provided by <strong>[Royal Western India Turf Club Ltd]</strong> (&ldquo;Club&rdquo;, &ldquo;We&rdquo;, &ldquo;Us&rdquo;, &ldquo;Our&rdquo;) for membership-related payments.<br><br>
                    By initiating a transaction through the payment gateway, you (&ldquo;User&rdquo; / &ldquo;Member&rdquo;) agree to comply with and be bound by these Terms.<br><br>
                    <em>Effective Date: 01-04-2026 &nbsp;|&nbsp; Last Updated: 16-04-2026</em>"
                ],

                [
                    "Scope of Payment Facility",
                    "The online payment gateway may be used solely for:
                    <ul style='padding-left:18px;margin-top:8px;'>
                    <li>Annual Subscription Charges</li>
                    <li>Approved Miscellaneous Membership Charges</li>
                    <li>The outstanding payment ledger shall be displayed on the payment page. Payments are required to be made in full, and no partial payments will be allowed against the selected transactions.</li>
                    </ul>
                    <br>This facility is <strong>strictly restricted to membership-related transactions only</strong> and shall not be used for any other purposes."
                ],

                [
                    "Payment Gateway",
                    "<ul style='padding-left:18px;'>
                    <li>All transactions are processed through an authorized third-party payment gateway <strong>(Easebuzz)</strong>.</li>
                    <li>The Club does not collect or store sensitive financial information such as card details, CVV, or banking credentials.</li>
                    <li>Users are required to ensure that the payment details entered are accurate.</li>
                    </ul>"
                ],

                [
                    "Convenience Fees",
                    "<ul style='padding-left:18px;'>
                    <li><b>A convenience fee / transaction charge</b> may be levied on each payment made through the online payment gateway.</li>
                    <li>Such charges are <strong>over and above the applicable membership fees.</strong></li>
                    <li>The convenience fee may vary based on the payment mode (UPI, Net Banking, Debit/Credit Card, etc.) and will be displayed at the time of transaction before payment confirmation.</li>
                    <li>The User agrees to bear these charges.</li>
                    </ul>"
                ],

                [
                    "GST Compliance",
                    "<ul style='padding-left:18px;'>
                    <li>All membership fees are subject to GST as applicable.</li>
                    <li>GST-compliant invoices will be issued for all transactions.</li>
                    <li>Refund-related tax adjustments if any, will be handled as per statutory provisions.</li>
                    </ul>"
                ],

                [
                    "Payment Confirmation",
                    "<ul style='padding-left:18px;'>
                    <li>A transaction shall be considered successful only upon receipt of confirmation from the payment gateway.</li>
                    <li>Upon successful payment, a confirmation receipt will be generated and shared with the User.</li>
                    <li>In case of failure, the User should verify the status with their bank or payment provider.</li>
                    </ul>"
                ],

                [
                    "Failed Transactions",
                    "<ul style='padding-left:18px;'>
                    <li>If the payment amount is debited but the transaction is unsuccessful, the amount will generally be <strong>reversed by the bank/payment gateway within 5&ndash;7 working days</strong>.</li>
                    <li>The Club shall not be liable for delays caused by banks or payment networks.</li>
                    </ul>"
                ],

                [
                    "Refund Policy Reference",
                    "<ul style='padding-left:18px;'>
                    <li>Refunds, if applicable, will be processed <strong>strictly as per the Refund Policy</strong> published on the website.</li>
                    <li>Users are advised to review the Refund Policy before making any payment.</li>
                    </ul>"
                ],

                [
                    "User Responsibilities",
                    "The User agrees to:
                    <ul style='padding-left:18px;margin-top:8px;'>
                    <li>Provide accurate payment and personal details</li>
                    <li>Use the payment facility only for lawful purposes</li>
                    <li>Not engage in fraudulent or unauthorized transactions</li>
                    <li>Ensure sufficient funds are available before initiating payment</li>
                    </ul>"
                ],

                [
                    "Prohibited Use",
                    "The payment gateway shall not be used for:
                    <ul style='padding-left:18px;margin-top:8px;'>
                    <li>Any illegal or unauthorized activities</li>
                    <li>Transactions not related to membership services</li>
                    <li>Any form of betting, gambling, or wagering</li>
                    </ul>
                    <br>Any misuse may result in suspension of membership and legal action."
                ],

                [
                    "Chargeback & Dispute Handling",
                    "<ul style='padding-left:18px;'>
                    <li>Users must first contact the Club for any payment-related issues or disputes.</li>
                    <li>Initiating a chargeback without prior communication may result in suspension of services.</li>
                    <li>The Club reserves the right to contest chargebacks and provide necessary transaction evidence to banks/payment gateway.</li>
                    </ul>"
                ],

                [
                    "Limitation of Liability",
                    "The Club shall not be responsible for:
                    <ul style='padding-left:18px;margin-top:8px;'>
                    <li>Payment gateway downtime or technical failures</li>
                    <li>Banking network issues</li>
                    <li>Delays in transaction processing or reversals</li>
                    </ul>
                    <br>The payment gateway provider acts only as an intermediary and is not responsible for service delivery."
                ],

                [
                    "Security",
                    "<ul style='padding-left:18px;'>
                    <li>The payment process is secured through industry-standard encryption and compliance mechanisms.</li>
                    <li>Users are advised not to share confidential information such as OTP, passwords, or card details.</li>
                    </ul>"
                ],

                [
                    "Governing Law & Jurisdiction",
                    "<ul style='padding-left:18px;'>
                    <li>These Terms shall be governed by the laws of India.</li>
                    <li>Any disputes shall be subject to the jurisdiction of courts located in <strong>[Mumbai, Maharashtra]</strong>.</li>
                    </ul>"
                ],

                [
                    "Amendments",
                    "The Club reserves the right to modify these Terms at any time.<br>
                    Changes will be effective upon publication on the website."
                ],

                [
                    "Contact Information",
                    "<strong>Royal Western India Turf Club Ltd</strong><br><br>
                    <table style='border-collapse:collapse;font-size:14px;'>
                    <tr><td style='padding:3px 12px 3px 0;color:#64748b;font-weight:600;'>GSTIN</td><td>: 27AABCR8519H1Z6</td></tr>
                    <tr><td style='padding:3px 12px 3px 0;color:#64748b;font-weight:600;'>Address</td><td>: Race Course, K.K. Marg, Mahalakshmi,<br>&nbsp;&nbsp;&nbsp;Mumbai City, Maharashtra &ndash; 400034</td></tr>
                    <tr><td style='padding:3px 12px 3px 0;color:#64748b;font-weight:600;'>Email</td><td>: <a href='mailto:adm@rwitc.com' style='color:#0f172a;font-weight:700;'>adm@rwitc.com</a></td></tr>
                    <tr><td style='padding:3px 12px 3px 0;color:#64748b;font-weight:600;'>Phone</td><td>: 022 &ndash; 62670100<br>&nbsp;&nbsp;&nbsp;Ext (Adm Department): 117 / 119</td></tr>
                    </table>"
                ],

                [
                    "Acceptance",
                    "By proceeding with the payment, the User confirms that:
                    <ul style='padding-left:18px;margin-top:8px;'>
                    <li>They have read and understood these Terms</li>
                    <li>They agree to pay applicable charges including convenience fees</li>
                    <li>The transaction is made for legitimate membership purposes only</li>
                    </ul>"
                ],

                [
                    "Disclaimer",
                    "These Terms are prepared in accordance with standard payment gateway compliance requirements in India. In case of any conflict, applicable laws shall prevail."
                ]

            ];
            foreach ($terms_items as $i => $item): ?>
                <div style="background:white;border-radius:20px;border:1px solid #e2e8f0;margin-bottom:12px;overflow:hidden;">
                    <div style="display:flex;align-items:center;gap:14px;padding:18px 22px;cursor:pointer;" onclick="this.nextElementSibling.style.display=this.nextElementSibling.style.display==='none'?'block':'none'">
                        <div style="width:30px;height:30px;border-radius:8px;background:#0f172a;color:#eab308;font-size:13px;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><?php echo $i + 1; ?></div>
                        <div style="font-size:15px;font-weight:700;color:#0f172a;flex:1;"><?php echo $item[0]; ?></div>
                        <i class="fa-solid fa-chevron-down" style="color:#94a3b8;font-size:13px;"></i>
                    </div>
                    <div style="display:none;padding:0 22px 18px 66px;font-size:14px;color:#475569;line-height:1.85;"><?php echo $item[1]; ?></div>
                </div>
            <?php endforeach; ?>
        </section>
    </div>

    <!-- Floating Selection Bar -->
    <div class="bottom-action-bar" id="selection-bar">
        <div class="selection-stats">
            <div class="stat-badge" id="selected-count">0</div>
            <div class="stat-total">Total: <span id="total-amount">₹0.00</span></div>
        </div>
        <button class="btn-checkout" onclick="handlePayAll()">Proceed to Checkout</button>
    </div>
    <!-- CONSENT MODAL -->
    <div class="consent-modal-backdrop" id="consentModal">
        <div class="consent-modal-sheet">

            <div class="consent-drag-handle"></div>

            <div class="consent-modal-header">
                <div class="consent-modal-icon">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <div>
                    <strong>Confirm Payment</strong>
                    <p style="font-size:13px;color:#64748b;">Please accept before proceeding</p>
                </div>
            </div>

            <div class="consent-box">
                <label>
                    <input type="checkbox" id="consent1">
                    <div class="consent-text">
                        I confirm that I have read and accept the Terms & Conditions, Refund Policy, and Privacy Policy, and agree to pay applicable charges including convenience fees for this transaction.
                    </div>
                </label>
            </div>

            <div class="consent-box">
                <label>
                    <input type="checkbox" id="consent2">
                    <div class="consent-text">
                        Convenience fees will be applied based on the selected payment mode. The applicable charges will be displayed once you are redirected to the payment gateway page.
                    </div>
                </label>
            </div>

            <div class="consent-modal-actions">
                <button class="btn-consent-cancel" onclick="closeConsent()">Cancel</button>
                <button class="btn-consent-pay" id="consentBtn" disabled onclick="proceedPayment()">
                    Proceed to Pay
                </button>
            </div>

        </div>
    </div>

    <script>
        const selected = {};
        let isProcessing = false;

        function toggleMenu() {
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('overlay').classList.toggle('active');
        }

        function switchView(view) {
            localStorage.setItem('activeTab', view);
            document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
            document.querySelectorAll('.view-section').forEach(s => s.classList.remove('active'));

            const views = {
                pending: ['nav-pending', 'pending-section'],
                paid: ['nav-paid', 'paid-section'],
                contact: ['nav-contact', 'contact-section'],
                refund: ['nav-refund', 'refund-section'],
                terms: ['nav-terms', 'terms-section'],
            };
            if (views[view]) {
                document.getElementById(views[view][0]).classList.add('active');
                document.getElementById(views[view][1]).classList.add('active');
            }
            if (window.innerWidth <= 1024) toggleMenu();
        }

        function toggleSelection(id, amt) {
            const card = document.getElementById(`card-${id}`);
            if (selected[id]) {
                delete selected[id];
                card.classList.remove('selected');
            } else {
                selected[id] = amt;
                card.classList.add('selected');
            }
            updateBar();
        }

        function updateBar() {
            const bar = document.getElementById('selection-bar');
            const ids = Object.keys(selected);
            const total = ids.reduce((sum, k) => sum + selected[k], 0);

            if (ids.length > 0) {
                bar.classList.add('visible');
                document.getElementById('selected-count').textContent = ids.length;
                document.getElementById('total-amount').textContent = '₹' + total.toLocaleString('en-IN', {
                    minimumFractionDigits: 2
                });
            } else {
                bar.classList.remove('visible');
            }
        }

        let pendingData = {};

        function handlePay(id, amt) {
            if (isProcessing) return;
            pendingData = {
                amt: amt,
                info: "Invoice Payment " + id,
                ids: id
            };
            openConsent();
        }

        function handlePayAll() {
            const ids = Object.keys(selected);
            const total = ids.reduce((sum, k) => sum + selected[k], 0);

            if (ids.length > 0) {
                pendingData = {
                    amt: total,
                    info: "Bulk Payment",
                    ids: ids.join(',')
                };
                openConsent();
            }
        }

        function submitForm(amt, info, invoiceIds) {
            document.getElementById('txnid').value = "TXN" + Date.now();
            // document.getElementById('amount').value = "1.00";
            document.getElementById('amount').value = parseFloat(amt).toFixed(2);
            // Replace any special characters in productinfo to stay safe with gateway validation
            document.getElementById('productinfo').value = info.replace(/[^a-zA-Z0-9 ]/g, "");
            document.getElementById('udf1').value = invoiceIds;
            document.getElementById('udf2').value = "<?php echo $membership_id; ?>";
            document.getElementById('paymentForm').submit();
        }

        window.addEventListener('DOMContentLoaded', () => {
            const savedTab = localStorage.getItem('activeTab') || 'pending';
            switchView(savedTab);
            initPagination('pending-section', 'pending-pagination');  
            initPagination('paid-section', 'paid-pagination'); 
        });


        function openConsent() {
            document.getElementById('consentModal').classList.add('open');
            btn.disabled = !(c1.checked && c2.checked);
        }

        function closeConsent() {
            document.getElementById('consentModal').classList.remove('open');
        }

        const c1 = document.getElementById('consent1');
        const c2 = document.getElementById('consent2');
        const btn = document.getElementById('consentBtn');

        [c1, c2].forEach(c => {
            c.addEventListener('change', () => {
                btn.disabled = !(c1.checked && c2.checked);
            });
        });

        function proceedPayment() {
            isProcessing = true;

            const btn = document.getElementById('consentBtn');
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Processing...';
            btn.disabled = true;

            document.getElementById('consentModal').classList.remove('open');
            document.getElementById('paymentOverlay').classList.add('visible');

            document.getElementById('consent1_val').value = c1.checked ? 1 : 0;
            document.getElementById('consent2_val').value = c2.checked ? 1 : 0;

            setTimeout(() => {
                submitForm(pendingData.amt, pendingData.info, pendingData.ids);
            }, 400);
        }
    </script>
    <script>
        // ── Pagination ──
        const ITEMS_PER_PAGE = 5;

        function initPagination(sectionId, paginationId) {
            const list = document.querySelector(`#${sectionId} .invoice-list`);
            if (!list) return;
            const cards = Array.from(list.querySelectorAll('.invoice-card'));
            if (cards.length === 0) return;

            const totalPages = Math.ceil(cards.length / ITEMS_PER_PAGE);
            let currentPage = 1;

            function render(page) {
                currentPage = page;
                cards.forEach((card, i) => {
                    const start = (page - 1) * ITEMS_PER_PAGE;
                    const end = page * ITEMS_PER_PAGE;
                    card.style.display = (i >= start && i < end) ? '' : 'none';
                });
                buildControls();
                const section = document.getElementById(sectionId);
                if (section) section.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }

            function buildControls() {
                const pg = document.getElementById(paginationId);
                pg.innerHTML = '';
                if (totalPages <= 1) return;

                const isMobile = window.innerWidth <= 768;

                const prev = document.createElement('button');
                prev.className = 'page-btn';
                prev.innerHTML = '<i class="fa-solid fa-chevron-left"></i>';
                prev.disabled = currentPage === 1;
                prev.onclick = () => render(currentPage - 1);
                pg.appendChild(prev);

              // Page number buttons — on mobile show max 3 pages around current
                let pagesToShow = [];
                if (isMobile) {
                    if (totalPages <= 3) {
                        pagesToShow = Array.from({ length: totalPages }, (_, i) => i + 1);
                    } else {
                        if (currentPage === 1) pagesToShow = [1, 2, 3];
                        else if (currentPage === totalPages) pagesToShow = [totalPages - 2, totalPages - 1, totalPages];
                        else pagesToShow = [currentPage - 1, currentPage, currentPage + 1];
                    }
                } else {
                    pagesToShow = Array.from({ length: totalPages }, (_, i) => i + 1);
                }

                pagesToShow.forEach(i => {
                    const btn = document.createElement('button');
                    btn.className = 'page-btn' + (i === currentPage ? ' active' : '');
                    btn.textContent = i;
                    btn.onclick = () => render(i);
                    pg.appendChild(btn);
                });

                const next = document.createElement('button');
                next.className = 'page-btn';
                next.innerHTML = '<i class="fa-solid fa-chevron-right"></i>';
                next.disabled = currentPage === totalPages;
                next.onclick = () => render(currentPage + 1);
                pg.appendChild(next);

                const info = document.createElement('span');
                info.className = 'page-info';
                info.textContent = `Page ${currentPage} of ${totalPages}`;
                pg.appendChild(info);
            }

            window.addEventListener('resize', () => buildControls());

            render(1);
        }
    </script>

    <div class="payment-overlay" id="paymentOverlay">
        <div class="pay-spinner"></div>
        <div class="pay-overlay-text">
            <div class="pay-title">Redirecting to secure payment</div>
            <div class="pay-sub">Please do not press back or refresh</div>
        </div>
        <div class="pay-overlay-dots">
            <span></span><span></span><span></span>
        </div>
    </div>
</body>

</html>