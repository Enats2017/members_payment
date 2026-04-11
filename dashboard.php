<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pending Subscriptions</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet" />
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f3f4f8;
            min-height: 100vh;
            padding-bottom: 90px;
        }

        /* ── Header ── */
        header {
            background: #1a2744;
            padding: 0 2rem;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .logo-icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .logo-text {
            color: #fff;
            font-size: 15px;
            font-weight: 500;
            letter-spacing: 0.02em;
        }

        .header-center {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            text-align: center;
        }

        .welcome-label {
            font-size: 11px;
            color: #9faec8;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .welcome-name {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            color: #fff;
        }

        .user-id {
            background: rgba(255, 255, 255, 0.1);
            border: 0.5px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 6px 14px;
            font-size: 12px;
            color: #c8d4e8;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .id-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #4ade80;
        }

        /* ── Main ── */
        main {
            padding: 2rem;
            max-width: 860px;
            margin: 0 auto;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            color: #1a2744;
        }

        .badge {
            background: #fff3cd;
            color: #8a6400;
            font-size: 11px;
            font-weight: 500;
            padding: 3px 10px;
            border-radius: 20px;
            border: 0.5px solid #f0c040;
        }

        /* ── Cart info bar ── */
        .cart-summary {
            margin-bottom: 1.5rem;
            background: #fff8e8;
            border: 0.5px solid #f0c040;
            border-radius: 12px;
            padding: 0.75rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #6b4e00;
        }

        .cart-summary svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        .empty-cart {
            display: none;
        }

        /* ── Subscription Card ── */
        .sub-card {
            background: #ffffff;
            border: 0.5px solid #e0e3eb;
            border-radius: 12px;
            padding: 0.9rem 1.1rem;
            margin-bottom: 12px;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        .sub-card:hover {
            border-color: #c0c8d8;
            box-shadow: 0 2px 8px rgba(26, 39, 68, 0.06);
        }

        .sub-card.in-cart {
            border-left: 3px solid #e8a838;
        }

        /* Row 1: year (left) + amount (right) */
        .card-row1 {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .card-year {
            font-size: 15px;
            font-weight: 500;
            color: #1a2744;
        }

        .card-amount {
            font-size: 15px;
            font-weight: 500;
            color: #1a2744;
        }

        .currency {
            font-size: 12px;
            color: #6b7a99;
        }

        /* Row 2: label (left) + actions (right) */
        .card-row2 {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-label {
            font-size: 13px;
            color: #6b7a99;
        }

        .card-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-cart {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: 1.5px solid #e8a838;
            background: transparent;
            font-size: 22px;
            line-height: 1;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #e8a838;
            font-weight: 400;
            flex-shrink: 0;
            transition: background 0.12s;
        }

        .btn-cart:hover {
            background: #fff8e8;
        }

        .btn-cart.added {
            background: #e8a838;
            color: #fff;
            border-color: #e8a838;
        }

        .btn-pay {
            background: #1a2744;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 7px 18px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
            transition: background 0.15s;
            white-space: nowrap;
        }

        .btn-pay:hover {
            background: #263a6a;
        }

        /* ── Sticky Footer ── */
        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #1a2744;
            padding: 0 2rem;
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 -4px 24px rgba(26, 39, 68, 0.18);
            z-index: 100;
        }

        .footer-left {
            display: flex;
            flex-direction: column;
        }

        .footer-label {
            color: #9faec8;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .footer-items {
            color: #c8d4e8;
            font-size: 13px;
            margin-top: 2px;
        }

        .footer-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .footer-amount-wrap {
            display: flex;
            align-items: baseline;
            gap: 4px;
        }

        .footer-currency {
            font-size: 14px;
            color: #9faec8;
        }

        .footer-amount {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            color: #e8a838;
        }

        .btn-pay-all {
            background: #e8a838;
            color: #1a2744;
            border: none;
            border-radius: 10px;
            padding: 10px 24px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
            transition: background 0.15s, opacity 0.15s;
            white-space: nowrap;
        }

        .btn-pay-all:hover {
            background: #f0b840;
        }

        .btn-pay-all:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        /* ── Mobile ── */
        @media (max-width: 480px) {
            header {
                padding: 0 0.875rem;
                height: auto;
                min-height: 56px;
                flex-wrap: wrap;
                gap: 6px;
                padding-top: 10px;
                padding-bottom: 10px;
            }

            .logo-text {
                display: none;
            }

            .header-center {
                position: static;
                transform: none;
                flex: 1;
                text-align: center;
            }

            .welcome-name {
                font-size: 15px;
            }

            .user-id {
                font-size: 11px;
                padding: 5px 10px;
            }

            main {
                padding: 0.875rem;
            }

            footer {
                padding: 0 0.875rem;
                height: auto;
                min-height: 64px;
                flex-wrap: wrap;
                gap: 6px;
                padding-top: 10px;
                padding-bottom: 10px;
            }

            .footer-amount {
                font-size: 20px;
            }

            .btn-pay-all {
                padding: 9px 14px;
                font-size: 13px;
            }

            body {
                padding-bottom: 100px;
            }
        }
    </style>
</head>

<body>
    <form id="paymentForm" method="POST" action="easebuzz.php?api_name=initiate_payment">
        <input type="hidden" name="txnid" id="txnid">
        <input type="hidden" name="amount" id="amount">
        <input type="hidden" name="firstname" value="Deepak">
        <input type="hidden" name="email" value="test@test.com">
        <input type="hidden" name="phone" value="9999999999">
        <input type="hidden" name="productinfo" id="productinfo">
        <input type="hidden" name="surl" value="http://localhost:3000/response.php">
        <input type="hidden" name="furl" value="http://localhost:3000/response.php">
    </form>

    <header>
        <div class="logo">
            <div class="logo-icon">
                <img src="./assets/images/logo.png" alt="Logo" />
            </div>
            <span class="logo-text">RWITC</span>
        </div>
        <div class="header-center">
            <div class="welcome-label">Welcome back</div>
            <div class="welcome-name">Jonh Doe</div>
        </div>
        <div class="user-id">
            <div class="id-dot"></div>
            ID: MBR-2024
        </div>
    </header>

    <main>
        <div class="section-header">
            <div class="section-title">Pending Subscriptions</div>
            <div class="badge" id="pending-count">3 pending</div>
        </div>

        <!-- Cart info bar -->
        <div id="cart-info" class="cart-summary empty-cart">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="9" cy="21" r="1" />
                <circle cx="20" cy="21" r="1" />
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
            </svg>
            <span id="cart-text">0 items added to cart</span>
        </div>

        <!-- Subscription Cards -->
        <div id="sub-list">

            <div class="sub-card" data-id="1" data-amount="6000">
                <div class="card-row1">
                    <div class="card-year">2024–2025</div>
                    <div class="card-amount"><span class="currency">₹</span>6,000</div>
                </div>
                <div class="card-row2">
                    <div class="card-label">Annual Membership Subscription</div>
                    <div class="card-actions">
                        <button class="btn-cart" id="cart-1" onclick="toggleCart(1, 6000, this)" title="Add to cart">+</button>
                        <button class="btn-pay" onclick="handlePay(1)">Pay</button>
                    </div>
                </div>
            </div>

            <div class="sub-card" data-id="2" data-amount="4500">
                <div class="card-row1">
                    <div class="card-year">2023–2024</div>
                    <div class="card-amount"><span class="currency">₹</span>4,500</div>
                </div>
                <div class="card-row2">
                    <div class="card-label">Annual Membership Subscription</div>
                    <div class="card-actions">
                        <button class="btn-cart" id="cart-2" onclick="toggleCart(2, 4500, this)" title="Add to cart">+</button>
                        <button class="btn-pay" onclick="handlePay(2)">Pay</button>
                    </div>
                </div>
            </div>

            <div class="sub-card" data-id="3" data-amount="7500">
                <div class="card-row1">
                    <div class="card-year">2022–2023</div>
                    <div class="card-amount"><span class="currency">₹</span>7,500</div>
                </div>
                <div class="card-row2">
                    <div class="card-label">Annual Membership Subscription</div>
                    <div class="card-actions">
                        <button class="btn-cart" id="cart-3" onclick="toggleCart(3, 7500, this)" title="Add to cart">+</button>
                        <button class="btn-pay" onclick="handlePay(3)">Pay</button>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- Sticky Footer Total -->
    <footer>
        <div class="footer-left">
            <div class="footer-label">Total Pending</div>
            <div class="footer-items" id="total-items">Select items to pay</div>
        </div>
        <div class="footer-right">
            <div class="footer-amount-wrap">
                <span class="footer-currency">₹</span>
                <span class="footer-amount" id="total-amount">0</span>
            </div>
            <button class="btn-pay-all" id="btn-pay-all" onclick="handlePayAll()" disabled>Pay Now</button>
        </div>
    </footer>

    <script>
        const cart = {};

        function toggleCart(id, amount, btn) {
            if (cart[id]) {
                delete cart[id];
                btn.classList.remove('added');
                document.querySelector(`.sub-card[data-id="${id}"]`).classList.remove('in-cart');
            } else {
                cart[id] = amount;
                btn.classList.add('added');
                document.querySelector(`.sub-card[data-id="${id}"]`).classList.add('in-cart');
            }
            updateTotal();
        }

        function updateTotal() {
            const ids = Object.keys(cart);
            const total = ids.reduce((sum, k) => sum + cart[k], 0);
            document.getElementById('total-amount').textContent = total.toLocaleString('en-IN');

            const info = document.getElementById('cart-info');
            const text = document.getElementById('cart-text');
            const itemsEl = document.getElementById('total-items');
            const payBtn = document.getElementById('btn-pay-all');

            if (ids.length > 0) {
                info.classList.remove('empty-cart');
                text.textContent = ids.length + ' item' + (ids.length > 1 ? 's' : '') + ' added to cart';
                itemsEl.textContent = ids.length + ' item' + (ids.length > 1 ? 's' : '') + ' selected';
                payBtn.disabled = false;
            } else {
                info.classList.add('empty-cart');
                itemsEl.textContent = 'Select items to pay';
                payBtn.disabled = true;
            }
        }

        // function handlePay(id) {
        //     const card = document.querySelector(`.sub-card[data-id="${id}"]`);
        //     const year = card.querySelector('.card-year').textContent;
        //     const amt = card.querySelector('.card-amount').textContent.replace('₹', '').trim();
        //     alert('Redirecting to payment for ' + year + ' — ₹' + amt);
        //     // Replace alert() with your actual payment gateway redirect
        // }

        function handlePay(id) {
            const card = document.querySelector(`.sub-card[data-id="${id}"]`);
            const year = card.querySelector('.card-year').textContent;
            const amt = card.getAttribute("data-amount");
            document.getElementById('txnid').value = "TXN" + Math.floor(Math.random() * 100000);
            document.getElementById('amount').value = parseFloat(amt).toFixed(2);
            document.getElementById('productinfo').value = "Membership";
            document.getElementById('paymentForm').submit();
        }

        // function handlePayAll() {
        //     const ids = Object.keys(cart);
        //     const total = ids.reduce((sum, k) => sum + cart[k], 0);
        //     document.getElementById('paymentForm').submit();
        // }

        function handlePayAll() {
            const ids = Object.keys(cart);
            const total = ids.reduce((sum, k) => sum + cart[k], 0);
            document.getElementById('txnid').value = "TXN" + Math.floor(Math.random() * 100000);
            document.getElementById('amount').value = parseFloat(total).toFixed(2);
            document.getElementById('productinfo').value = "Multiple Subscriptions";
            document.getElementById('paymentForm').submit();
        }
    </script>

</body>

</html>