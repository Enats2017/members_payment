<?php
session_start();

$config = require __DIR__ . '/config/config.php';

$conn = new mysqli(
    $config['DB_HOST'],
    $config['DB_USER'],
    $config['DB_PASSWORD'],
    $config['DB_NAME']
);

if ($conn->connect_error) {
    die("Database Connection Failed");
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = trim($_POST['password'] ?? '');
    
    if (empty($u) || empty($p)) {
        $error = 'Username and password are required.';
    } else {
        // Query the admin_users table
        $stmt = $conn->prepare("SELECT id, name, password FROM admin_users WHERE username = ? AND status = 1");
        $stmt->bind_param("s", $u);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            // Verify the hashed password
            if (password_verify($p, $user['password'])) {
                // Update last_login timestamp
                $updateStmt = $conn->prepare("UPDATE admin_users SET last_login = NOW() WHERE id = ?");
                $updateStmt->bind_param("i", $user['id']);
                $updateStmt->execute();
                
                // Set session variables
                $_SESSION['cms_admin_logged_in'] = true;
                $_SESSION['cms_admin_user'] = $u;
                $_SESSION['cms_admin_id'] = $user['id'];
                $_SESSION['cms_admin_name'] = $user['name'];
                
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Invalid username or password.';
            }
        } else {
            $error = 'Invalid username or password.';
        }
    }
}

if (!empty($_SESSION['cms_admin_logged_in'])) {
    header('Location: dashboard.php'); 
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Login | Members Payment Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
:root{
  --red:#e53935;--blue:#1565c0;--blue-btn:#1e88e5;
  --bg:#f0f2f5;--white:#fff;--border:#e0e0e0;
  --text:#212121;--text-sec:#616161;--radius:8px;
}
body{font-family:'Inter',sans-serif;background:var(--bg);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:16px;}
.login-card{background:var(--white);border-radius:12px;box-shadow:0 4px 24px rgba(0,0,0,.12);width:100%;max-width:400px;overflow:hidden;}
.login-header{background:linear-gradient(135deg,#1a237e 0%,#1565c0 100%);padding:32px 32px 28px;text-align:center;}
.login-header h1{color:#fff;font-size:20px;font-weight:700;margin-bottom:4px;}
.login-header p{color:rgba(255,255,255,.7);font-size:13px;}
.login-logo{width:52px;height:52px;background:rgba(255,255,255,.15);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;}
.login-logo svg{color:#fff;}
.login-body{padding:28px 32px 32px;}
.form-group{margin-bottom:18px;}
.form-group label{display:block;font-size:12px;font-weight:600;color:var(--text-sec);text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px;}
.form-group input{width:100%;border:1.5px solid var(--border);border-radius:var(--radius);padding:11px 14px;font-size:14px;font-family:'Inter',sans-serif;color:var(--text);outline:none;transition:border-color .2s,box-shadow .2s;}
.form-group input:focus{border-color:var(--blue-btn);box-shadow:0 0 0 3px rgba(30,136,229,.12);}
.btn-login{width:100%;background:var(--blue-btn);color:#fff;border:none;border-radius:var(--radius);padding:12px;font-size:14px;font-weight:600;font-family:'Inter',sans-serif;cursor:pointer;transition:background .2s;margin-top:4px;}
.btn-login:hover{background:var(--blue);}
.btn-login:active{transform:scale(.99);}
.error-msg{background:#ffebee;color:#c62828;border:1px solid #ffcdd2;border-radius:var(--radius);padding:10px 14px;font-size:13px;margin-bottom:16px;}
.login-footer{text-align:center;margin-top:20px;font-size:12px;color:var(--text-sec);}
</style>
</head>
<body>
<div class="login-card">
  <div class="login-header">
    <div class="login-logo">
      <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
    </div>
    <h1>Members Payment Admin</h1>
    <p>Sign in to your account</p>
  </div>
  <div class="login-body">
    <?php if ($error): ?>
    <div class="error-msg"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST">
      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" placeholder="Enter username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autofocus/>
      </div>
     <div class="form-group">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
        <label>Password</label>
    </div>

    <input type="password" name="password" placeholder="Enter password" required/>
   <div style="text-align:right; margin-top:8px;">
    <a href="forgot-password.php"
       style="font-size:12px;text-decoration:none;color:#1e88e5;">
        Forgot Password?
    </a>
</div>
</div>
      <button type="submit" class="btn-login">Sign In</button>
    <!--   <div class="login-footer">
   <a href="forgot-password.php">Forgot Username / Password?</a>
</div> -->
    </form>
    <!-- <div class="login-footer">Default: admin / admin@123</div> -->
  </div>
</div>
</body>
</html>
