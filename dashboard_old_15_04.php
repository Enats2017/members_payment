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

        .nav-link:hover, .nav-link.active {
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
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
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
            padding: 2.5rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            margin-bottom: 2rem;
        }

        .section-title h1 {
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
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
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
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
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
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
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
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
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%) translateY(100px);
            background: var(--primary);
            color: white;
            padding: 1.2rem 2rem;
            border-radius: 100px;
            display: flex;
            align-items: center;
            gap: 2rem;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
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
                padding: 1.5rem;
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
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(5px);
            z-index: 999;
            display: none;
        }

        .overlay.active {
            display: block;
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
                        <?php foreach ($pending_invoices as $invoice): ?>
                            <div class="invoice-card" id="card-<?php echo $invoice['id']; ?>">
                                <div class="selection-check" onclick="toggleSelection(<?php echo $invoice['id']; ?>, <?php echo $invoice['Amount']; ?>)">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                                <div class="card-info">
                                    <span class="fy">Year: <?php echo htmlspecialchars($invoice['year']); ?></span>
                                    <h3>Annual Membership Subscription</h3>
                                    <span class="inv-id">INV NO: #<?php echo htmlspecialchars($invoice['Invoice_Id']); ?></span>
                                </div>
                                <div class="card-amount">
                                    <span class="lbl">Amount</span>
                                    <div class="val">₹<?php echo number_format($invoice['Amount'], 2); ?></div>
                                </div>
                                <div class="card-actions">
                                    <a href="print_invoice.php?invId=<?php echo $invoice['Invoice_Id']; ?>" target="_blank" class="btn btn-view">
                                        <i class="fa-regular fa-file-pdf"></i> View
                                    </a>
                                    <button class="btn btn-pay" onclick="handlePay(<?php echo $invoice['id']; ?>, <?php echo $invoice['Amount']; ?>)">
                                        Pay Now
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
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
                        <?php foreach ($paid_invoices as $invoice): ?>
                            <div class="invoice-card">
                                <div class="card-info" style="margin-left: 0;">
                                    <span class="fy">Year: <?php echo htmlspecialchars($invoice['year']); ?></span>
                                    <h3>Annual Membership Subscription</h3>
                                    <div style="color: #10b981; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 8px;">
                                        <i class="fa-solid fa-circle-check"></i>
                                        Paid on <?php echo date('d M Y', strtotime($invoice['receipt_date'])); ?>
                                    </div>
                                </div>
                                <div class="card-amount">
                                    <span class="lbl">Total Paid</span>
                                    <div class="val" style="color: #10b981;">₹<?php echo number_format($invoice['Amount'], 2); ?></div>
                                </div>
                                <div class="card-actions">
                                    <a href="print_invoice.php?invId=<?php echo $invoice['Invoice_Id']; ?>" target="_blank" class="btn btn-view">
                                        Invoice
                                    </a>
                                    <a href="print_receipt.php?receipt_id=<?php echo $invoice['receipt_id']; ?>&Membership_number=<?php echo $membership_id; ?>&Category=<?php echo $invoice['Category']; ?>" target="_blank" class="btn btn-receipt">
                                        <i class="fa-solid fa-receipt"></i> Receipt
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </div>

    <!-- Floating Selection Bar -->
    <div class="bottom-action-bar" id="selection-bar">
        <div class="selection-stats">
            <div class="stat-badge" id="selected-count">0</div>
            <div class="stat-total">Total: <span id="total-amount">₹0.00</span></div>
        </div>
        <button class="btn-checkout" onclick="handlePayAll()">Proceed to Checkout</button>
    </div>

    <script>
        const selected = {};

        function toggleMenu() {
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('overlay').classList.toggle('active');
        }

        function switchView(view) {
            document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
            document.querySelectorAll('.view-section').forEach(s => s.classList.remove('active'));

            if (view === 'pending') {
                document.getElementById('nav-pending').classList.add('active');
                document.getElementById('pending-section').classList.add('active');
            } else {
                document.getElementById('nav-paid').classList.add('active');
                document.getElementById('paid-section').classList.add('active');
            }
            if(window.innerWidth <= 1024) toggleMenu();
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
                document.getElementById('total-amount').textContent = '₹' + total.toLocaleString('en-IN', { minimumFractionDigits: 2 });
            } else {
                bar.classList.remove('visible');
            }
        }

        function handlePay(id, amt) {
            submitForm(amt, "Invoice Payment " + id, id);
        }

        function handlePayAll() {
            const ids = Object.keys(selected);
            const total = ids.reduce((sum, k) => sum + selected[k], 0);
            if (ids.length > 0) {
                submitForm(total, "Bulk Subscription Payment", ids.join(','));
            }
        }

        function submitForm(amt, info, invoiceIds) {
            document.getElementById('txnid').value = "TXN" + Date.now();
            document.getElementById('amount').value = parseFloat(amt).toFixed(2);
            // Replace any special characters in productinfo to stay safe with gateway validation
            document.getElementById('productinfo').value = info.replace(/[^a-zA-Z0-9 ]/g, "");
            document.getElementById('udf1').value = invoiceIds;
            document.getElementById('udf2').value = "<?php echo $membership_id; ?>";
            document.getElementById('paymentForm').submit();
        }
    </script>
</body>

</html>

