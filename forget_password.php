<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <title>Forgot Password | RWITC Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        :root {
            --primary: #0f172a;
            --secondary: #1e293b;
            --accent: #eab308;
            --white: #ffffff;
            --transition: all 0.3s ease;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: url('assets/images/rwitcBackground2.jpeg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
        }

        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.85) 0%, rgba(15, 23, 42, 0.45) 100%);
            z-index: 1;
        }

        .wrapper {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 450px;
        }

        /* ── SCREENS ── */
        .screen {
            display: none;
            animation: fadeSlideUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .screen.active {
            display: block;
        }

        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(30px) scale(0.97); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* ── CARD ── */
        .card {
            background: rgba(255, 255, 255, 0.95);
            padding: 3rem 2.5rem;
            border-radius: 30px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        /* ── BACK BUTTON ── */
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            color: #64748b;
            background: none;
            border: none;
            cursor: pointer;
            padding: 6px 10px 6px 4px;
            border-radius: 10px;
            transition: var(--transition);
            margin-bottom: 1.5rem;
            font-family: inherit;
        }

        .back-btn:hover {
            color: var(--primary);
            background: #f1f5f9;
        }

        .back-btn i {
            font-size: 0.8rem;
        }

        /* ── STEP DOTS ── */
        .steps {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 2rem;
        }

        .step-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #e2e8f0;
            transition: var(--transition);
        }

        .step-dot.active {
            background: var(--accent);
            width: 24px;
            border-radius: 4px;
        }

        .step-dot.done {
            background: #22c55e;
        }

        /* ── HEADER ── */
        .header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .icon-wrap {
            width: 72px;
            height: 72px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.25rem;
            font-size: 1.75rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .icon-gold { background: linear-gradient(135deg, #fef9c3, #fde68a); color: #92400e; }
        .icon-blue { background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #1d4ed8; }

        .header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: var(--primary);
            margin-bottom: 6px;
        }

        .header p {
            font-size: 0.9rem;
            color: #64748b;
            line-height: 1.55;
        }

        .header p strong {
            color: #334155;
        }

        /* ── FORM ── */
        .form-group {
            margin-bottom: 1.4rem;
            position: relative;
        }

        .form-group label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 7px;
            margin-left: 4px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap i.icon-left {
            position: absolute;
            left: 1.1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.9rem;
            transition: var(--transition);
            pointer-events: none;
        }

        input[type="text"],
        input[type="password"],
        input[type="tel"] {
            width: 100%;
            padding: 1rem 1.1rem 1rem 3.2rem;
            border: 2px solid #e2e8f0;
            border-radius: 14px;
            font-size: 0.95rem;
            font-family: inherit;
            color: var(--primary);
            background: #f8fafc;
            transition: var(--transition);
        }

        input:focus {
            outline: none;
            border-color: var(--accent);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(234, 179, 8, 0.12);
        }

        /* ── OTP GRID ── */
        .otp-grid {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .otp-grid input {
            width: 52px;
            height: 58px;
            text-align: center;
            font-size: 1.4rem;
            font-weight: 700;
            padding: 0;
            border-radius: 14px;
            border: 2px solid #e2e8f0;
            background: #f8fafc;
            color: var(--primary);
            transition: var(--transition);
            caret-color: var(--accent);
        }

        .otp-grid input:focus {
            border-color: var(--accent);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(234, 179, 8, 0.12);
        }

        .otp-grid input.filled {
            border-color: #22c55e;
            background: #f0fdf4;
        }

        /* ── PASSWORD STRENGTH ── */
        .strength-bar {
            height: 4px;
            border-radius: 4px;
            background: #e2e8f0;
            margin-top: 8px;
            overflow: hidden;
        }

        .strength-fill {
            height: 100%;
            border-radius: 4px;
            width: 0;
            transition: width 0.4s ease, background 0.4s ease;
        }

        .strength-label {
            font-size: 0.75rem;
            font-weight: 600;
            margin-top: 5px;
            color: #94a3b8;
            text-align: right;
            min-height: 16px;
            transition: color 0.3s;
        }

        /* ── PASSWORD TOGGLE ── */
        .pwd-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #94a3b8;
            font-size: 0.85rem;
            transition: var(--transition);
            padding: 4px;
        }

        .pwd-toggle:hover {
            color: var(--primary);
        }

        /* ── PRIMARY BUTTON ── */
        .btn-primary {
            width: 100%;
            padding: 1rem;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 0.97rem;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.2);
            font-family: inherit;
            margin-top: 0.5rem;
        }

        .btn-primary:hover:not(:disabled) {
            background: #1e293b;
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.3);
        }

        .btn-primary:active:not(:disabled) {
            transform: translateY(0);
        }

        .btn-primary:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        /* ── LOADER ── */
        .loader {
            width: 18px;
            height: 18px;
            border: 2.5px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
            display: none;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        /* ── ALERTS ── */
        .alert {
            padding: 0.9rem 1rem;
            border-radius: 12px;
            font-size: 0.88rem;
            font-weight: 500;
            margin-bottom: 1.25rem;
            display: none;
            align-items: flex-start;
            gap: 10px;
            border: 1px solid;
            line-height: 1.5;
        }

        .alert.show { display: flex; }
        .alert.error   { background: #fef2f2; color: #991b1b; border-color: #fecaca; }
        .alert.success { background: #f0fdf4; color: #166534; border-color: #bbf7d0; }
        .alert i { margin-top: 1px; flex-shrink: 0; }

        /* ── RESEND ROW ── */
        .resend-row {
            text-align: center;
            margin-top: 1.25rem;
            font-size: 0.85rem;
            color: #64748b;
        }

        .resend-btn {
            background: none;
            border: none;
            cursor: pointer;
            color: var(--primary);
            font-weight: 700;
            font-family: inherit;
            font-size: 0.85rem;
            text-decoration: underline;
            transition: var(--transition);
        }

        .resend-btn:disabled {
            color: #94a3b8;
            text-decoration: none;
            cursor: default;
        }

        .resend-btn:hover:not(:disabled) {
            color: #eab308;
        }

        #timer {
            font-weight: 600;
            color: #94a3b8;
        }

        /* ── SUCCESS SCREEN ── */
        .success-icon-wrap {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2.5rem;
            color: #059669;
            box-shadow: 0 8px 25px rgba(5, 150, 105, 0.2);
            animation: popIn 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        @keyframes popIn {
            from { transform: scale(0); opacity: 0; }
            to   { transform: scale(1); opacity: 1; }
        }

        /* ── FOOTER ── */
        .footer-note {
            text-align: center;
            font-size: 0.8rem;
            color: #94a3b8;
            margin-top: 1.5rem;
        }

        .footer-note a {
            color: #64748b;
            font-weight: 600;
            text-decoration: none;
        }

        .footer-note a:hover {
            color: var(--primary);
        }

        /* ── MOBILE ── */
        @media (max-width: 480px) {
            .card { padding: 2.25rem 1.4rem; border-radius: 24px; }
            .header h2 { font-size: 1.5rem; }
            .otp-grid input { width: 44px; height: 52px; font-size: 1.2rem; }
        }
    </style>
</head>

<body>

<div class="wrapper">

    <!-- ══════════════════════════════════════
         SCREEN 1 — Enter Membership Number
    ══════════════════════════════════════ -->
    <div class="screen active" id="screen-1">
        <div class="card">
            <button class="back-btn" onclick="goToLogin()">
                <i class="fa-solid fa-chevron-left"></i> Back to Login
            </button>

            <div class="steps">
                <div class="step-dot active"></div>
                <div class="step-dot"></div>
                <div class="step-dot"></div>
            </div>

            <div class="header">
                <div class="icon-wrap icon-gold">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <h2>Forgot Password?</h2>
                <p>Enter your <strong>Email</strong> and we'll send a verification code to your registered contact.</p>
            </div>

            <div class="alert error" id="alert-s1">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span id="alert-s1-msg"></span>
            </div>

            <div class="form-group">
                <label>Membership Email</label>
                <div class="input-wrap">
                    <input type="text" id="s1-membership" placeholder="e.g. demo@gmail.com" autocomplete="off" maxlength="30" />
                    <i class="fa-solid fa-address-card icon-left"></i>
                </div>
            </div>

            <button class="btn-primary" id="s1-btn" onclick="submitMembership()">
                <span id="s1-btn-text">Send OTP</span>
                <i class="fa-solid fa-paper-plane" id="s1-btn-icon"></i>
                <div class="loader" id="s1-loader"></div>
            </button>

            <div class="footer-note">
                Remembered it? <a href="index.php">Sign in</a>
            </div>
        </div>
    </div>

    <!-- ══════════════════════════════════════
         SCREEN 2 — OTP Verification
    ══════════════════════════════════════ -->
    <div class="screen" id="screen-2">
        <div class="card">
            <button class="back-btn" onclick="goToScreen(1)">
                <i class="fa-solid fa-chevron-left"></i> Back
            </button>

            <div class="steps">
                <div class="step-dot done"></div>
                <div class="step-dot active"></div>
                <div class="step-dot"></div>
            </div>

            <div class="header">
                <div class="icon-wrap icon-blue">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h2>Verify OTP</h2>
                <p>A 6-digit code was sent to the contact linked to <strong id="s2-membership-display"></strong>. Enter it below.</p>
            </div>

            <div class="alert error" id="alert-s2">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span id="alert-s2-msg"></span>
            </div>
            <div class="alert success" id="alert-s2-success">
                <i class="fa-solid fa-circle-check"></i>
                <span id="alert-s2-success-msg"></span>
            </div>

            <div class="form-group">
                <label>Enter 6-Digit Code</label>
                <div class="otp-grid">
                    <input type="tel" maxlength="1" class="otp-input" id="otp0" inputmode="numeric" />
                    <input type="tel" maxlength="1" class="otp-input" id="otp1" inputmode="numeric" />
                    <input type="tel" maxlength="1" class="otp-input" id="otp2" inputmode="numeric" />
                    <input type="tel" maxlength="1" class="otp-input" id="otp3" inputmode="numeric" />
                    <input type="tel" maxlength="1" class="otp-input" id="otp4" inputmode="numeric" />
                    <input type="tel" maxlength="1" class="otp-input" id="otp5" inputmode="numeric" />
                </div>
            </div>

            <button class="btn-primary" id="s2-btn" onclick="submitOTP()">
                <span id="s2-btn-text">Verify Code</span>
                <i class="fa-solid fa-check-circle" id="s2-btn-icon"></i>
                <div class="loader" id="s2-loader"></div>
            </button>

            <div class="resend-row">
                Didn't receive it?
                <button class="resend-btn" id="resend-btn" onclick="resendOTP()" disabled>Resend OTP</button>
                <span id="timer"></span>
            </div>
        </div>
    </div>

    <!-- ══════════════════════════════════════
         SCREEN 3 — Set New Password
    ══════════════════════════════════════ -->
    <div class="screen" id="screen-3">
        <div class="card">
            <div class="steps">
                <div class="step-dot done"></div>
                <div class="step-dot done"></div>
                <div class="step-dot active"></div>
            </div>

            <div class="header">
                <div class="icon-wrap icon-gold">
                    <i class="fa-solid fa-key"></i>
                </div>
                <h2>New Password</h2>
                <p>Create a strong new password for your account.</p>
            </div>

            <div class="alert error" id="alert-s3">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span id="alert-s3-msg"></span>
            </div>

            <div class="form-group">
                <label>New Password</label>
                <div class="input-wrap">
                    <input type="password" id="s3-pwd" placeholder="Min. 8 characters" oninput="checkStrength()" autocomplete="new-password" />
                    <i class="fa-solid fa-lock icon-left"></i>
                    <button class="pwd-toggle" type="button" onclick="togglePwd('s3-pwd', this)">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
                <div class="strength-bar">
                    <div class="strength-fill" id="strength-fill"></div>
                </div>
                <div class="strength-label" id="strength-label"></div>
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <div class="input-wrap">
                    <input type="password" id="s3-confirm" placeholder="Re-enter password" autocomplete="new-password" />
                    <i class="fa-solid fa-lock-open icon-left"></i>
                    <button class="pwd-toggle" type="button" onclick="togglePwd('s3-confirm', this)">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
            </div>

            <button class="btn-primary" id="s3-btn" onclick="submitNewPassword()">
                <span id="s3-btn-text">Reset Password</span>
                <i class="fa-solid fa-floppy-disk" id="s3-btn-icon"></i>
                <div class="loader" id="s3-loader"></div>
            </button>
        </div>
    </div>

    <!-- ══════════════════════════════════════
         SCREEN 4 — Success
    ══════════════════════════════════════ -->
    <div class="screen" id="screen-4">
        <div class="card" style="text-align: center; padding: 3.5rem 2.5rem;">
            <div class="success-icon-wrap">
                <i class="fa-solid fa-check"></i>
            </div>
            <h2 style="font-family: 'Playfair Display', serif; font-size: 1.8rem; color: var(--primary); margin-bottom: 10px;">
                Password Reset!
            </h2>
            <p style="color: #64748b; font-size: 0.92rem; line-height: 1.6; margin-bottom: 2rem;">
                Your password has been successfully updated.<br>You can now log in with your new credentials.
            </p>
            <button class="btn-primary" onclick="goToLogin()" style="max-width: 280px; margin: 0 auto;">
                <i class="fa-solid fa-right-to-bracket"></i>
                <span>Back to Login</span>
            </button>
            <div class="footer-note" style="margin-top: 2rem;">
                &copy; 2026 Royal Western India Turf Club, Ltd.
            </div>
        </div>
    </div>

</div><!-- end .wrapper -->

<script>
    // ─────────────────────────────────────────
    // STATE
    // ─────────────────────────────────────────
    let membershipId  = '';
    let otpToken      = '';   // Store token/session returned by your backend
    let timerInterval = null;

    // ─────────────────────────────────────────
    // NAVIGATION
    // ─────────────────────────────────────────
    function goToLogin() {
        window.location.href = 'index.php'; // Change to your login page path
    }

    function goToScreen(n) {
        document.querySelectorAll('.screen').forEach(s => {
            s.classList.remove('active');
            s.style.animation = 'none';
        });
        const target = document.getElementById('screen-' + n);
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                target.style.animation = '';
                target.classList.add('active');
            });
        });
    }

    // ─────────────────────────────────────────
    // HELPERS
    // ─────────────────────────────────────────
    function setLoading(screen, loading) {
        const btn    = document.getElementById('s' + screen + '-btn');
        const text   = document.getElementById('s' + screen + '-btn-text');
        const icon   = document.getElementById('s' + screen + '-btn-icon');
        const loader = document.getElementById('s' + screen + '-loader');
        const labels = { 1: ['Sending...', 'Send OTP'], 2: ['Verifying...', 'Verify Code'], 3: ['Updating...', 'Reset Password'] };
        btn.disabled         = loading;
        loader.style.display = loading ? 'block' : 'none';
        if (icon) icon.style.display = loading ? 'none' : 'inline';
        text.textContent = loading ? labels[screen][0] : labels[screen][1];
    }

    function showAlert(screen, type, msg) {
        hideAlerts(screen);
        const isSuccess = type === 'success';
        const id  = isSuccess ? 'alert-s' + screen + '-success' : 'alert-s' + screen;
        const el  = document.getElementById(id);
        if (!el) return;
        const span = el.querySelector('span');
        if (span) span.textContent = msg;
        el.classList.add('show');
    }

    function hideAlerts(screen) {
        ['alert-s' + screen, 'alert-s' + screen + '-success'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.classList.remove('show');
        });
    }

    // ─────────────────────────────────────────
    // SCREEN 1 — Submit Membership Number
    // ─────────────────────────────────────────
    function submitMembership() {
        hideAlerts(1);
        const val = document.getElementById('s1-membership').value.trim();
        if (!val) {
            showAlert(1, 'error', 'Please enter your Email.');
            return;
        }

        membershipId = val;
        setLoading(1, true);

        fetch('api/forgot_password.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ membership_id: membershipId })
        })
        .then(res => res.json())
        .then(data => {
            setLoading(1, false);
            if (data.status === 'success') {
                otpToken = data.token || ''; // Store token if your backend returns one
                document.getElementById('s2-membership-display').textContent = membershipId;
                goToScreen(2);
                clearOTPInputs();
                startTimer(60);
                setTimeout(() => document.getElementById('otp0').focus(), 300);
            } else {
                showAlert(1, 'error', data.message);
            }
        })
        .catch(() => {
            setLoading(1, false);
            showAlert(1, 'error', 'Connection error. Please try again.');
        });
    }

    // ─────────────────────────────────────────
    // SCREEN 2 — OTP Verification
    // ─────────────────────────────────────────
    function submitOTP() {
        hideAlerts(2);
        const code = getOTPValue();
        if (code.length < 6) {
            showAlert(2, 'error', 'Please enter the complete 6-digit code.');
            return;
        }

        setLoading(2, true);

        fetch('api/verify_otp.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ membership_id: membershipId, otp: code, token: otpToken })
        })
        .then(res => res.json())
        .then(data => {
            setLoading(2, false);
            if (data.status === 'success') {
                otpToken = data.reset_token || otpToken; // Update token for password reset step
                clearInterval(timerInterval);
                goToScreen(3);
            } else {
                showAlert(2, 'error', data.message);
            }
        })
        .catch(() => {
            setLoading(2, false);
            showAlert(2, 'error', 'Connection error. Please try again.');
        });
    }

    function resendOTP() {
        hideAlerts(2);
        document.getElementById('resend-btn').disabled = true;

        fetch('api/resend_otp.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ membership_id: membershipId })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                showAlert(2, 'success', 'A new code has been sent to your registered contact.');
                clearOTPInputs();
                setTimeout(() => document.getElementById('otp0').focus(), 100);
                startTimer(60);
            } else {
                showAlert(2, 'error', data.message);
                document.getElementById('resend-btn').disabled = false;
            }
        })
        .catch(() => {
            showAlert(2, 'error', 'Connection error. Please try again.');
            document.getElementById('resend-btn').disabled = false;
        });
    }

    // OTP input — auto-advance, backspace, paste
    document.querySelectorAll('.otp-input').forEach((input, i, arr) => {
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Backspace') {
                if (!this.value && i > 0) arr[i - 1].focus();
                this.classList.remove('filled');
            }
        });
        input.addEventListener('input', function () {
            const val = this.value.replace(/\D/g, '');
            this.value = val ? val[val.length - 1] : '';
            this.classList.toggle('filled', !!this.value);
            if (this.value && i < arr.length - 1) arr[i + 1].focus();
        });
        input.addEventListener('paste', function (e) {
            e.preventDefault();
            const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '');
            pasted.split('').forEach((ch, j) => {
                if (arr[i + j]) { arr[i + j].value = ch; arr[i + j].classList.add('filled'); }
            });
            const next = Math.min(i + pasted.length, arr.length - 1);
            arr[next].focus();
        });
    });

    function getOTPValue() {
        return Array.from(document.querySelectorAll('.otp-input')).map(i => i.value).join('');
    }

    function clearOTPInputs() {
        document.querySelectorAll('.otp-input').forEach(i => { i.value = ''; i.classList.remove('filled'); });
    }

    function startTimer(seconds) {
        clearInterval(timerInterval);
        const resendBtn = document.getElementById('resend-btn');
        const timerEl   = document.getElementById('timer');
        let remaining   = seconds;
        resendBtn.disabled  = true;
        timerEl.textContent = ' in ' + remaining + 's';
        timerInterval = setInterval(() => {
            remaining--;
            if (remaining <= 0) {
                clearInterval(timerInterval);
                resendBtn.disabled  = false;
                timerEl.textContent = '';
            } else {
                timerEl.textContent = ' in ' + remaining + 's';
            }
        }, 1000);
    }

    // ─────────────────────────────────────────
    // SCREEN 3 — Set New Password
    // ─────────────────────────────────────────
    function checkStrength() {
        const val   = document.getElementById('s3-pwd').value;
        const fill  = document.getElementById('strength-fill');
        const label = document.getElementById('strength-label');
        let score   = 0;
        if (val.length >= 8)          score++;
        if (/[A-Z]/.test(val))        score++;
        if (/[0-9]/.test(val))        score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;
        const levels = [
            { w: '0%',   c: '#e2e8f0', t: '' },
            { w: '25%',  c: '#ef4444', t: 'Weak' },
            { w: '50%',  c: '#f97316', t: 'Fair' },
            { w: '75%',  c: '#eab308', t: 'Good' },
            { w: '100%', c: '#22c55e', t: 'Strong' },
        ];
        const l = levels[score];
        fill.style.width      = l.w;
        fill.style.background = l.c;
        label.textContent     = l.t;
        label.style.color     = l.c;
    }

    function togglePwd(id, btn) {
        const input = document.getElementById(id);
        const icon  = btn.querySelector('i');
        if (input.type === 'password') {
            input.type    = 'text';
            icon.className = 'fa-solid fa-eye-slash';
        } else {
            input.type    = 'password';
            icon.className = 'fa-solid fa-eye';
        }
    }

    function submitNewPassword() {
        hideAlerts(3);
        const pwd     = document.getElementById('s3-pwd').value;
        const confirm = document.getElementById('s3-confirm').value;

        if (pwd.length < 8) {
            showAlert(3, 'error', 'Password must be at least 8 characters.');
            return;
        }
        if (pwd !== confirm) {
            showAlert(3, 'error', 'Passwords do not match. Please try again.');
            return;
        }

        setLoading(3, true);

        fetch('api/reset_password.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ membership_id: membershipId, token: otpToken, password: pwd })
        })
        .then(res => res.json())
        .then(data => {
            setLoading(3, false);
            if (data.status === 'success') {
                goToScreen(4);
            } else {
                showAlert(3, 'error', data.message);
            }
        })
        .catch(() => {
            setLoading(3, false);
            showAlert(3, 'error', 'Connection error. Please try again.');
        });
    }

    // ─────────────────────────────────────────
    // ENTER KEY SUPPORT
    // ─────────────────────────────────────────
    document.getElementById('s1-membership').addEventListener('keydown', function (e) {
        if (e.key === 'Enter') submitMembership();
    });

    document.querySelectorAll('.otp-input').forEach(input => {
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') submitOTP();
        });
    });

    document.getElementById('s3-pwd').addEventListener('keydown', function (e) {
        if (e.key === 'Enter') submitNewPassword();
    });

    document.getElementById('s3-confirm').addEventListener('keydown', function (e) {
        if (e.key === 'Enter') submitNewPassword();
    });
</script>

</body>
</html>