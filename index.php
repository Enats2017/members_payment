<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <title>Member Login | RWITC Portal</title>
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
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            padding: 20px;
        }

        /* Gradient Overlay for Background */
        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.8) 0%, rgba(15, 23, 42, 0.4) 100%);
            z-index: 1;
        }

        .login-wrapper {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 450px;
            perspective: 1000px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 3.5rem 2.5rem;
            border-radius: 30px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: cardFloat 1s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes cardFloat {
            from { opacity: 0; transform: translateY(40px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .logo-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .logo-box {
            width: 90px;
            height: 90px;
            background: white;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
        }

        .logo-box img {
            width: 100%;
            height: auto;
        }

        .logo-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.25rem;
            color: var(--primary);
            letter-spacing: -0.5px;
            margin-bottom: 5px;
        }

        .logo-header p {
            font-size: 0.9rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 8px;
            margin-left: 5px;
        }

        .input-container {
            position: relative;
        }

        .input-container i {
            position: absolute;
            left: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            transition: var(--transition);
        }

        input {
            width: 100%;
            padding: 1.1rem 1.25rem 1.1rem 3.5rem;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            font-size: 1rem;
            font-family: inherit;
            color: var(--primary);
            background: #f8fafc;
            transition: var(--transition);
        }

        input:focus {
            outline: none;
            border-color: var(--accent);
            background: white;
            box-shadow: 0 0 0 4px rgba(234, 179, 8, 0.1);
        }

        input:focus + i {
            color: var(--accent);
        }

        .btn-login {
            width: 100%;
            padding: 1.1rem;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.2);
        }

        .btn-login:hover {
            background: #1e293b;
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(15, 23, 42, 0.3);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        #errorMsg {
            background: #fee2e2;
            color: #991b1b;
            padding: 1rem;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 500;
            text-align: center;
            margin-bottom: 1.5rem;
            display: none;
            border: 1px solid #fecaca;
        }

        .login-footer {
            margin-top: 2.5rem;
            text-align: center;
            color: #94a3b8;
            font-size: 0.85rem;
        }

        /* Mobile Adjustments */
        @media (max-width: 480px) {
            .login-card {
                padding: 2.5rem 1.5rem;
                border-radius: 24px;
            }
            .logo-header h1 { font-size: 1.75rem; }
        }

        /* Spinner for Loading */
        .loader {
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,0.3);
            border-top: 3px solid white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            display: none;
        }

        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

    </style>
</head>

<body>
    <div class="login-wrapper">
        <div class="login-card">
            <div class="logo-header">
                <div class="logo-box">
                    <img src="assets/images/rwitc_logo3.png" alt="RWITC">
                </div>
                <h1>Welcome Back</h1>
                <p>Member Login Portal</p>
            </div>

            <form id="loginform">
                <div id="errorMsg"></div>

                <div class="form-group">
                    <label>Membership Number</label>
                    <div class="input-container">
                        <i class="fa-solid fa-address-card"></i>
                        <input id="input-username" type="text" placeholder="Enter your number" autocomplete="off" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Access Password</label>
                    <div class="input-container">
                        <i class="fa-solid fa-key"></i>
                        <input id="input-password" type="password" placeholder="••••••••" autocomplete="off" required>
                    </div>
                </div>
           <!--      <div style="text-align: right; margin-top: -0.75rem; margin-bottom: 1rem;">
                    <a href="forget_password.php" id="forgotLink" style="font-size: 0.85rem; color: #64748b; text-decoration: none; font-weight: 500;">
                        Forgot password?
                    </a>
                </div> -->
                <button type="submit" class="btn-login" id="submitBtn">
                    <span>Log In</span>
                    <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    <div class="loader" id="loader"></div>
                </button>
            </form>

            <div class="login-footer">
                &copy; 2026 Royal Western India Turf Club, Ltd.
            </div>
        </div>
    </div>

    <script>
        document.getElementById("loginform").addEventListener("submit", function(e) {
            e.preventDefault();
            
            const btn = document.getElementById("submitBtn");
            const btnSpan = btn.querySelector('span');
            const btnIcon = btn.querySelector('.fa-arrow-right-to-bracket');
            const loader = document.getElementById("loader");
            const errorEl = document.getElementById("errorMsg");

            // Reset UI
            errorEl.style.display = "none";
            btn.disabled = true;
            btnSpan.textContent = "Authenticating...";
            btnIcon.style.display = "none";
            loader.style.display = "block";

            fetch("api/login.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                    membership_id: document.getElementById("input-username").value,
                    password: document.getElementById("input-password").value
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status == "success") {
                    window.location.href = "./dashboard.php";
                } else {
                    errorEl.innerText = data.message;
                    errorEl.style.display = "block";
                    btn.disabled = false;
                    btnSpan.textContent = "Log In";
                    btnIcon.style.display = "block";
                    loader.style.display = "none";
                }
            })
            .catch(err => {
                errorEl.innerText = "Connection error. Please try again.";
                errorEl.style.display = "block";
                btn.disabled = false;
                btnSpan.textContent = "Log In";
                btnIcon.style.display = "block";
                loader.style.display = "none";
            });
        });
    </script>
</body>

</html>