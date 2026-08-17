<?php
include_once(__DIR__ . '/auth_guard.php');
$activePage = 'admin';
$pageTitle  = 'Admin Management';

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

$msg = "";
$msgType = "";

$result = $conn->query(
"SELECT MAX(id) max_id FROM admin_users"
);

$row = $result->fetch_assoc();

$nextId = ($row['max_id'] ?? 0) + 1;

$group_id = $nextId;

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $name = trim($_POST['name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = trim($_POST['role'] ?? '');
    $rawPassword = $_POST['password'] ?? '';

    if (
        empty($name) ||
        empty($username) ||
        empty($email) ||
        empty($role) ||
        empty($rawPassword)
    ) {

        $msg = "All fields required";
        $msgType = "error";

    } else {

        $password = password_hash(
            $rawPassword,
            PASSWORD_DEFAULT
        );

        $check = $conn->prepare(
        "SELECT id
        FROM admin_users
        WHERE username=?
        OR email=?"
        );

        $check->bind_param(
            "ss",
            $username,
            $email
        );

        $check->execute();

        if ($check->get_result()->num_rows > 0) {

            $msg = " Username or Email already exists. Please try a different one.";
            $msgType = "error";

        } else {

            $stmt = $conn->prepare(
            "INSERT INTO admin_users
            (
                user_group_id,
                name,
                username,
                email,
                password,
                role,
                updated_at
            )
            VALUES
            (?,?,?,?,?,?,NOW())"
            );

            $stmt->bind_param(
                "ssssss",
                $group_id,
                $name,
                $username,
                $email,
                $password,
                $role
            );

            if ($stmt->execute()) {

                $msg = "Admin Created Successfully";
                $msgType = "success";

            $nextId++;

            $group_id = $nextId;

                        } else {

                            $msg = "Insert Failed";
                            $msgType = "error";
                        }
                    }
                }
            }
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1">

<title>Admin Management</title>

<link
href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
rel="stylesheet">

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
.nav-item:hover{background:rgba(255,255,255,.08);}
.nav-item:hover span, .nav-item:hover svg{color:#fff!important;}

/* MAIN */
.main{margin-left:var(--sidebar-w);flex:1;display:flex;flex-direction:column;min-height:100vh;min-width:0;}

/* TOPBAR */
.topbar{background:var(--white);border-bottom:1px solid var(--border);padding:0 16px;height:48px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;box-shadow:var(--shadow);}

/* PAGE */
.page{padding:14px 16px 24px;flex:1;min-width:0;display:flex;justify-content:center;align-items:flex-start;}
.page-header{display:flex;align-items:center;gap:10px;margin-bottom:12px;}
.page-header-bar{width:4px;height:22px;background:var(--red);border-radius:2px;flex-shrink:0;}
.page-header h1{font-size:17px;font-weight:700;}

/* CARD */
.card{background:var(--white);border-radius:var(--radius);box-shadow:var(--shadow);max-width:520px;width:100%;margin-top:40px;}
.card-header{padding:10px 16px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;font-size:14px;font-weight:600;color:var(--text);border-bottom:1px solid var(--border);}
.card-header h2{font-size:14px;font-weight:600;color:var(--text);}

.form-area{padding:24px;}

.row{display:flex;gap:16px;margin-bottom:4px;}
.col{flex:1;}

label{display:block;margin-bottom:8px;font-size:12px;font-weight:600;color:var(--text);text-transform:capitalize;}

input,select{width:100%;padding:10px 12px;border:1.5px solid var(--border);border-radius:var(--radius);margin-bottom:16px;font-size:13px;font-family:'Inter',sans-serif;transition:border-color .2s;}
input:focus,select:focus{outline:none;border-color:var(--blue-btn);box-shadow:0 0 0 3px rgba(30,136,229,.1);}

.group-box{background:#eff6ff;border-left:3px solid var(--blue-btn);padding:12px 14px;border-radius:4px;margin-bottom:20px;font-size:13px;}
.group-box b{font-weight:600;color:#1e3a8a;}

.btn{background:#1e3a8a;border:none;padding:10px 24px;color:#fff;border-radius:var(--radius);cursor:pointer;font-weight:600;font-size:13px;width:100%;transition:background .2s;font-family:'Inter',sans-serif;}
.btn:hover{background:#142d5c;}

.success{background:#d4edda;border:1px solid #c3e6cb;color:#155724;padding:12px 14px;border-radius:var(--radius);margin-bottom:16px;font-size:13px;}

.error{background:#f8d7da;border:1px solid #f5c6cb;color:#721c24;padding:12px 14px;border-radius:var(--radius);margin-bottom:16px;font-size:13px;}

/* ── RESPONSIVE ── */
@media(max-width:768px){
  .sidebar{transform:translateX(-100%);}
  .sidebar.open{transform:translateX(0);}
  .main{margin-left:0;width:100%;}
  .topbar{padding:0 12px;height:48px;}
  .page{padding:10px 10px 24px;}
  .page-header{margin-bottom:10px;}
  .page-header h1{font-size:15px;}
  .row{flex-direction:column;gap:0;}
  .card{max-width:100%;margin-top:20px;}
}

@media(max-width:480px){
  .topbar{height:46px;padding:0 10px;}
  .page{padding:8px 8px 20px;}
  .form-area{padding:16px;}
}

</style>

</head>

<body>

<?php include_once __DIR__ . '/sidebar.php'; ?>

<div class="main">
  <?php include_once __DIR__ . '/topbar.php'; ?>

  <div class="page">
    <div class="card">
      <div class="card-header">
        Create New Super Admin or Sub Admin
      </div>
      <div class="form-area">
        <?php if($msg){ ?>
        <div class="<?= $msgType ?>">
          <?= $msg ?>
        </div>
        <?php } ?>

        <form method="POST">
          <div class="row">
            <div class="col">
              <label>Name</label>
              <input name="name" placeholder="Enter Name" autocomplete="off" required>
            </div>
            <div class="col">
              <label>Username</label>
              <input name="username" placeholder="Enter Username" autocomplete="off" required>
            </div>
          </div>

          <label>Email</label>
          <input type="email" name="email" placeholder="Enter Email" required>

          <label>Password</label>
          <input type="password" name="password" placeholder="Enter Password" required>

          <label>Role</label>
          <select name="role" required>
            <option value="">Select Role</option>
            <option value="super_admin">Super Admin</option>
            <option value="sub_admin">Sub Admin</option>
          </select>

          <button type="submit" class="btn">Create Admin</button>
        </form>
      </div>
    </div>
  </div>
</div>

</body>

</html>