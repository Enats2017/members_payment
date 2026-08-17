<?php
session_start();
include_once(__DIR__ . '/auth_guard.php');
$activePage = 'admin';
$pageTitle  = 'Edit Admin User';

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

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($id <= 0){
    die("Invalid User ID");
}

$message = "";
$messageType = "";

/* UPDATE USER */
if($_SERVER['REQUEST_METHOD'] == "POST"){

    $name     = trim($_POST['name']);
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $role     = trim($_POST['role']);
    $password = trim($_POST['password']);

    /* ── FETCH EXISTING VALUES FOR AUDIT ── */
    $stmtPre = $conn->prepare("
        SELECT role, password
        FROM admin_users
        WHERE id = ?
    ");
    $stmtPre->bind_param("i", $id);
    $stmtPre->execute();
    $existing = $stmtPre->get_result()->fetch_assoc();
    $stmtPre->close();

    $oldRole = $existing['role'] ?? '';

    /* ── PERFORM UPDATE ── */
    if(!empty($password)){

        $hashPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("
            UPDATE admin_users 
            SET name=?,
                username=?,
                email=?,
                role=?,
                password=?,
                updated_at=NOW()
            WHERE id=?
        ");

        $stmt->bind_param(
            "sssssi",
            $name,
            $username,
            $email,
            $role,
            $hashPassword,
            $id
        );

    } else {

        $stmt = $conn->prepare("
            UPDATE admin_users 
            SET name=?,
                username=?,
                email=?,
                role=?,
                updated_at=NOW()
            WHERE id=?
        ");

        $stmt->bind_param(
            "ssssi",
            $name,
            $username,
            $email,
            $role,
            $id
        );
    }

    if($stmt->execute()){
        $message     = "Admin Updated Successfully";
        $messageType = "success";

        /* ── AUDIT LOGGING ── */
        $loggedInId = $_SESSION['cms_admin_id'] ?? 0;
        $ipAddress  = $_SERVER['REMOTE_ADDR']   ?? '';

        // Log role change only if role actually changed
        if($role !== $oldRole){
            $stmtLog = $conn->prepare("
                INSERT INTO admin_activity_logs
                    (updated_by, updated_user_id, field_name, old_value, new_value, action_type, ip_address, created_at)
                VALUES
                    (?, ?, 'role', ?, ?, 'ROLE UPDATE', ?, NOW())
            ");
            $stmtLog->bind_param(
                "iisss",
                $loggedInId,
                $id,
                $oldRole,
                $role,
                $ipAddress
            );
            $stmtLog->execute();
            $stmtLog->close();
        }

        // Log password change only if a new password was submitted
        if(!empty($password)){
            $oldVal = 'changed';
            $newVal = 'changed';
            $stmtLog = $conn->prepare("
                INSERT INTO admin_activity_logs
                    (updated_by, updated_user_id, field_name, old_value, new_value, action_type, ip_address, created_at)
                VALUES
                    (?, ?, 'password', ?, ?, 'PASSWORD UPDATE', ?, NOW())
            ");
            $stmtLog->bind_param(
                "iisss",
                $loggedInId,
                $id,
                $oldVal,
                $newVal,
                $ipAddress
            );
            $stmtLog->execute();
            $stmtLog->close();
        }

    } else {
        $message     = "Update Failed: " . $conn->error;
        $messageType = "error";
    }

    $stmt->close();
}


/* FETCH USER */

$stmt = $conn->prepare("
SELECT id,name,username,email,role
FROM admin_users
WHERE id=?
");

$stmt->bind_param("i",$id);

$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

if(!$user){
    die("User Not Found");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Edit Admin User</title>

<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
:root{
  --red:#e53935;--red-dark:#c62828;
  --blue:#1565c0;--blue-light:#1976d2;--blue-btn:#1e88e5;
  --bg:#f5f6fa;--white:#ffffff;--border:#e0e0e0;
  --text:#212121;--text-sec:#757575;--text-head:#424242;
  --success:#2e7d32;--fail:#c62828;
  --radius:6px;--shadow:0 1px 4px rgba(0,0,0,.10);
  --sidebar-w:210px;
}
body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;display:flex;}

/* SIDEBAR */
.sidebar{width:var(--sidebar-w);background:#1a237e;min-height:100vh;position:fixed;left:0;top:0;display:flex;flex-direction:column;z-index:200;transition:transform .3s;}
.sidebar-logo{padding:14px 16px 12px;border-bottom:1px solid rgba(255,255,255,.12);}
.sidebar-logo span{color:#fff;font-size:15px;font-weight:700;}
.sidebar-logo small{display:block;color:rgba(255,255,255,.55);font-size:10px;margin-top:2px;}
.sidebar nav{flex:1;padding:10px 0;}
.nav-item{display:flex;align-items:center;gap:10px;padding:9px 16px;color:rgba(255,255,255,.72);text-decoration:none;font-size:13px;font-weight:500;border-left:3px solid transparent;transition:all .2s;}
.nav-item:hover{background:rgba(255,255,255,.08);color:#fff;}
.nav-item.active{background:rgba(255,255,255,.12);color:#fff;border-left-color:#42a5f5;}
.nav-item svg{width:16px;height:16px;flex-shrink:0;}
.sidebar-footer{padding:12px 16px;border-top:1px solid rgba(255,255,255,.12);color:rgba(255,255,255,.5);font-size:10.5px;}

/* MAIN */
.main{margin-left:var(--sidebar-w);flex:1;display:flex;flex-direction:column;min-height:100vh;min-width:0;}

/* TOPBAR */
.topbar{background:var(--white);border-bottom:1px solid var(--border);padding:0 16px;height:48px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;box-shadow:var(--shadow);}
.topbar-left{display:flex;align-items:center;gap:10px;min-width:0;}
.hamburger{display:none;background:none;border:none;cursor:pointer;padding:4px;color:var(--text);flex-shrink:0;}
.topbar-title{font-size:13px;font-weight:600;white-space:nowrap;}
.topbar-right{display:flex;align-items:center;gap:8px;flex-shrink:0;}
.topbar-user{font-size:12px;color:var(--text-sec);font-weight:500;white-space:nowrap;}
.topbar-avatar{width:28px;height:28px;border-radius:50%;background:var(--red);color:#fff;font-weight:700;font-size:11px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.btn-logout{background:none;border:1.5px solid var(--border);color:var(--text-sec);font-size:11px;font-family:'Inter',sans-serif;padding:4px 9px;border-radius:var(--radius);cursor:pointer;font-weight:500;text-decoration:none;display:inline-flex;align-items:center;transition:all .2s;white-space:nowrap;}
.btn-logout:hover{background:#ffebee;border-color:#ef9a9a;color:var(--fail);}

/* PAGE */
.page{padding:20px 24px 32px;flex:1;min-width:0;}
.page-header{display:flex;align-items:center;gap:10px;margin-bottom:24px;}
.page-header-bar{width:4px;height:22px;background:var(--red);border-radius:2px;flex-shrink:0;}
.page-header h1{font-size:17px;font-weight:700;}
.page-desc{font-size:13px;color:var(--text-sec);margin-top:-8px;margin-bottom:20px;}

/* FORM CARD */
.form-card{
    background:var(--white);
    border-radius:var(--radius);
    box-shadow:var(--shadow);
    padding:32px;
    max-width:700px;
}

.form-group{
    margin-bottom:3px;
    display:flex;
    flex-direction:column;
}

.form-group label{
    font-size:13px;
    font-weight:600;
    margin-top:15px;
    margin-bottom:10px;
    color:var(--text-head);
}

.form-group input,
.form-group select{
    padding:12px 14px;
    border:1.5px solid var(--border);
    border-radius:var(--radius);
    font-size:13px;
    font-family:'Inter',sans-serif;
    color:var(--text);
    transition:all .2s;
}

.form-group input:focus,
.form-group select:focus{
    outline:none;
    border-color:var(--blue-btn);
    box-shadow:0 0 0 3px rgba(30,136,229,.1);
}

.form-actions{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-top:28px;
    padding-top:20px;
    border-top:1px solid var(--border);
}

.btn{
    padding:11px 24px;
    border:none;
    border-radius:var(--radius);
    font-size:13px;
    font-weight:600;
    font-family:'Inter',sans-serif;
    cursor:pointer;
    transition:all .2s;
    display:inline-flex;
    align-items:center;
    gap:8px;
    white-space:nowrap;
}

.btn-primary{
    background:var(--blue-btn);
    color:#fff;
    min-width:140px;
    justify-content:center;
}

.btn-primary:hover{
    background:var(--blue);
}

.btn-secondary{
    background:var(--white);
    border:1.5px solid var(--border);
    color:var(--text);
    min-width:120px;
    justify-content:center;
}

.btn-secondary:hover{
    background:var(--bg);
}

.alert{
    padding:12px 14px;
    border-radius:var(--radius);
    font-size:13px;
    margin-bottom:24px;
    display:flex;
    align-items:center;
    gap:10px;
}

.alert-success{
    background:#d4edda;
    color:#155724;
    border:1px solid #c3e6cb;
}

.alert-error{
    background:#f8d7da;
    color:#721c24;
    border:1px solid #f5c6cb;
}

.alert svg{
    width:18px;
    height:18px;
    flex-shrink:0;
}

.form-row{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
    margin-bottom:0;
}

.form-row .form-group{
    margin-bottom:0;
}

/* SIDEBAR OVERLAY */
.sidebar-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:199;}

/* ── RESPONSIVE ── */
@media(max-width:768px){
  .sidebar{transform:translateX(-100%);}
  .sidebar.open{transform:translateX(0);}
  .sidebar-overlay.show{display:block;}
  .main{margin-left:0;width:100%;}
  .hamburger{display:flex;}
  .topbar{padding:0 12px;height:48px;}
  .topbar-user{display:none;}
  .page{padding:16px 12px 24px;}
  .page-header{margin-bottom:16px;}
  .page-header h1{font-size:15px;}
  .page-desc{font-size:12px;}
  .form-card{padding:24px;max-width:100%;}
  .form-row{grid-template-columns:1fr;gap:16px;}
}

@media(max-width:480px){
  .topbar{height:46px;padding:0 10px;}
  .page{padding:16px 12px 24px;}
  .form-card{padding:20px;}
  .form-row{grid-template-columns:1fr;gap:16px;}
  .form-actions{flex-direction:column;gap:12px;}
  .btn{width:100%;min-width:unset;justify-content:center;}
}
</style>
</head>

<body>

<?php include_once __DIR__ . '/sidebar.php'; ?>

<div class="main">
  <?php include_once __DIR__ . '/topbar.php'; ?>

  <div class="page">
    <div class="page-header">
      <div class="page-header-bar"></div>
      <h1>Edit Admin User</h1>
    </div>
    <p class="page-desc">Update the admin user details below.</p>

    <div class="form-card">
      <?php if($message){ ?>
      <div class="alert alert-<?= $messageType ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <?php if($messageType === 'success'): ?>
          <polyline points="20 6 9 17 4 12"></polyline>
          <?php else: ?>
          <circle cx="12" cy="12" r="10"></circle>
          <line x1="12" y1="8" x2="12" y2="12"></line>
          <line x1="12" y1="16" x2="12.01" y2="16"></line>
          <?php endif; ?>
        </svg>
        <?= $message ?>
      </div>
      <?php } ?>

      <form method="POST">
        <div class="form-row">
          <div class="form-group">
            <label for="name">Full Name</label>
            <input 
              type="text"
              id="name"
              name="name"
              value="<?= htmlspecialchars($user['name']) ?>"
              required>
          </div>

          <div class="form-group">
            <label for="username">Username</label>
            <input 
              type="text"
              id="username"
              name="username"
              value="<?= htmlspecialchars($user['username']) ?>"
              required>
          </div>
        </div>

        <div class="form-group">
          <label for="email">Email Address</label>
          <input 
            type="email"
            id="email"
            name="email"
            value="<?= htmlspecialchars($user['email']) ?>"
            required>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="role">Role</label>
            <select id="role" name="role" required>
              <option value="super_admin" <?= $user['role']=="super_admin" ? "selected" : "" ?>>
                Super Admin
              </option>
              <option value="sub_admin" <?= $user['role']=="sub_admin" ? "selected" : "" ?>>
                Sub Admin
              </option>
            </select>
          </div>

          <div class="form-group">
            <label for="password">New Password</label>
            <input 
              type="password"
              id="password"
              name="password"
              placeholder="Leave blank to keep current password">
          </div>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
              <polyline points="17 21 17 13 7 13 7 21"></polyline>
              <polyline points="7 3 7 8 15 8"></polyline>
            </svg>
            Update Admin
          </button>
          <a href="members.php" class="btn btn-secondary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="19" y1="12" x2="5" y2="12"></line>
              <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Back
          </a>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>