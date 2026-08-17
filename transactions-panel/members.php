<?php
session_start();
include_once(__DIR__ . '/auth_guard.php');
$activePage = 'admin';
$pageTitle  = 'Admin Users';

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

$search = $_GET['search'] ?? '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 10;
$offset = ($page - 1) * $perPage;
$currentUserId = $_SESSION['cms_admin_id'] ?? 0;

// Count total records
$countQuery = "SELECT COUNT(*) as total FROM admin_users WHERE id != ?";
if ($search) {
    $searchTerm = "%{$search}%";
    $countQuery .= " AND (name LIKE ? OR username LIKE ? OR email LIKE ?)";
    $countStmt = $conn->prepare($countQuery);
    $countStmt->bind_param("isss", $currentUserId, $searchTerm, $searchTerm, $searchTerm);
    $countStmt->execute();
} else {
    $countStmt = $conn->prepare($countQuery);
    $countStmt->bind_param("i", $currentUserId);
    $countStmt->execute();
}
$countResult = $countStmt->get_result();
$totalRecords = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalRecords / $perPage);

// Get data
$sqlQuery = "SELECT id, name, username, email, role, status FROM admin_users WHERE id != ?";
if ($search) {
    $searchTerm = "%{$search}%";
    $sqlQuery .= " AND (name LIKE ? OR username LIKE ? OR email LIKE ?)";
    $stmt = $conn->prepare($sqlQuery . " ORDER BY id ASC LIMIT ? OFFSET ?");
    $stmt->bind_param("isssii", $currentUserId, $searchTerm, $searchTerm, $searchTerm, $perPage, $offset);
    $stmt->execute();
    $query = $stmt->get_result();
} else {
    $stmt = $conn->prepare($sqlQuery . " ORDER BY id ASC LIMIT ? OFFSET ?");
    $stmt->bind_param("iii", $currentUserId, $perPage, $offset);
    $stmt->execute();
    $query = $stmt->get_result();
}

if (!$query) {
    die("Query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Members List</title>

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
.page{padding:14px 16px 24px;flex:1;min-width:0;}
.page-header{display:flex;align-items:center;gap:10px;margin-bottom:12px;}
.page-header-bar{width:4px;height:22px;background:var(--red);border-radius:2px;flex-shrink:0;}
.page-header h1{font-size:17px;font-weight:700;}

/* MEMBER CARD */
.member-card{
    background:var(--white);
    padding:0;
    border-radius:var(--radius);
    box-shadow:var(--shadow);
    overflow:hidden;
}

.table-responsive{
    overflow-x:auto;
    padding:16px;
}

.member-table{
    width:100%;
    border-collapse:collapse;
    font-size:13px;
}

.member-table th{
    background:#1a237e;
    color:#fff;
    padding:12px;
    text-align:left;
    font-weight:600;
}

.member-table td{
    padding:12px;
    border-bottom:1px solid #e0e0e0;
}

.member-table tr:hover{
    background:#f5f5f5;
}

.password-col{
    font-family:monospace;
    color:#999;
    letter-spacing:2px;
    font-size:12px;
}

.role-badge{
    display:inline-block;
    padding:4px 12px;
    border-radius:20px;
    font-size:11px;
    font-weight:600;
    text-transform:uppercase;
    letter-spacing:0.5px;
}

.role-super{
    background:#fff3cd;
    color:#856404;
}

.role-sub{
    background:#d1ecf1;
    color:#0c5460;
}

/* ── RESPONSIVE ── */
@media(max-width:768px){
  .sidebar{transform:translateX(-100%);}
  .sidebar.open{transform:translateX(0);}
  .main{margin-left:0;width:100%;}
  .topbar{padding:0 12px;height:48px;}
  .page{padding:10px 10px 24px;}
  .page-header{margin-bottom:10px;}
  .page-header h1{font-size:15px;}
  .member-table{font-size:11px;}
}

@media(max-width:480px){
  .topbar{height:46px;padding:0 10px;}
  .page{padding:8px 8px 20px;}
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
      <h1>Admin Users</h1>
    </div>

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;gap:16px;flex-wrap:wrap;">
      <form method="GET" style="flex:1;min-width:250px;display:flex;gap:10px;">
        <input type="text" name="search" placeholder="Search by name, username or email..." value="<?= htmlspecialchars($search) ?>" style="flex:1;padding:10px 12px;border:1.5px solid var(--border);border-radius:var(--radius);font-size:13px;font-family:'Inter',sans-serif;">
        <button type="submit" style="background:var(--blue-btn);color:#fff;border:none;padding:10px 20px;border-radius:var(--radius);cursor:pointer;font-weight:600;font-size:13px;font-family:'Inter',sans-serif;white-space:nowrap;">Search</button>
      </form>
      <a href="admin-register.php" style="background:var(--blue-btn);color:#fff;text-decoration:none;padding:10px 20px;border-radius:var(--radius);cursor:pointer;font-weight:600;font-size:13px;font-family:'Inter',sans-serif;white-space:nowrap;display:inline-block;">+ Add Admin User</a>
    </div>

    <div class="member-card">
      <div class="table-responsive">
        <table class="member-table">
          <thead>
            <tr>
              <th style="width:50px;"><input type="checkbox" style="cursor:pointer;"></th>
              <th>ID</th>
              <th>NAME</th>
              <th>USERNAME</th>
              <th>EMAIL</th>
              <th>ROLE</th>
              <th>STATUS</th>
              <th>ACTIONS</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row = $query->fetch_assoc()){
              $roleClass = ($row['role'] === 'super_admin') ? 'role-super' : 'role-sub';
              $roleDisplay = ($row['role'] === 'super_admin') ? 'SUPER ADMIN' : 'SUB ADMIN';
              $statusText = $row['status'] ? 'Active' : 'Inactive';
            ?>
            <tr>
              <td style="text-align:center;"><input type="checkbox" style="cursor:pointer;"></td>
              <td style="color:#6c757d;font-weight:600;"><?= htmlspecialchars($row['id']) ?></td>
              <td style="font-weight:600;color:var(--text);"><?= htmlspecialchars($row['name']) ?></td>
              <td style="color:var(--text-sec);"><?= htmlspecialchars($row['username']) ?></td>
              <td style="color:var(--text-sec);font-size:12px;"><?= htmlspecialchars($row['email']) ?></td>
              <td><span class="role-badge <?= $roleClass ?>"><?= $roleDisplay ?></span></td>
              <td>
                <div style="display:flex;align-items:center;gap:8px;">
                  <div style="width:40px;height:20px;background:<?= $row['status'] ? '#28a745' : '#adb5bd' ?>;border-radius:10px;cursor:pointer;position:relative;transition:background 0.3s;" onclick="toggleStatus(<?= $row['id'] ?>)">
                    <div style="width:16px;height:16px;background:#fff;border-radius:50%;position:absolute;top:2px;left:<?= $row['status'] ? '22px' : '2px' ?>;transition:left 0.3s;"></div>
                  </div>
                  <span style="font-size:12px;color:var(--text-sec);"><?= $statusText ?></span>
                </div>
              </td>
              <td>
                <div style="display:flex;gap:8px;">
                  <a href="edit-admin.php?id=<?= $row['id'] ?>" style="padding:6px 10px;border:1px solid var(--border);border-radius:4px;color:var(--text);text-decoration:none;font-size:12px;cursor:pointer;background:var(--white);transition:all 0.2s;" title="Edit">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                      <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                    </svg>
                  </a>
                  <button onclick="deleteAdmin(<?= $row['id'] ?>)" style="padding:6px 10px;border:1px solid #dc3545;border-radius:4px;color:#dc3545;background:#fff;font-size:12px;cursor:pointer;transition:all 0.2s;" title="Delete">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <polyline points="3 6 5 6 21 6"></polyline>
                      <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                      <line x1="10" y1="11" x2="10" y2="17"></line>
                      <line x1="14" y1="11" x2="14" y2="17"></line>
                    </svg>
                  </button>
                </div>
              </td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>

      <?php if ($totalRecords == 0): ?>
      <div style="padding:20px;text-align:center;color:var(--text-sec);">
        No admin users found.
      </div>
      <?php else: ?>
      <div style="padding:16px;border-top:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
        <span style="font-size:12px;color:var(--text-sec);">Showing <?= ($offset + 1) ?> to <?= min($offset + $perPage, $totalRecords) ?> of <?= $totalRecords ?> results</span>
        <div style="display:flex;gap:8px;align-items:center;">
          <select onchange="window.location.href='?page=1&search=<?= urlencode($search) ?>&per_page=' + this.value" style="padding:6px 10px;border:1px solid var(--border);border-radius:4px;font-size:12px;cursor:pointer;">
            <option value="10" <?= $perPage == 10 ? 'selected' : '' ?>>10 per page</option>
            <option value="25" <?= $perPage == 25 ? 'selected' : '' ?>>25 per page</option>
            <option value="50" <?= $perPage == 50 ? 'selected' : '' ?>>50 per page</option>
          </select>
          <button onclick="if(<?= $page ?> > 1) window.location.href='?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>'" style="padding:6px 10px;border:1px solid var(--border);border-radius:4px;background:var(--white);cursor:pointer;font-size:12px;">←</button>
          <span style="font-size:12px;min-width:30px;text-align:center;"><?= $page ?></span>
          <button onclick="if(<?= $page ?> < <?= $totalPages ?>) window.location.href='?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>'" style="padding:6px 10px;border:1px solid var(--border);border-radius:4px;background:var(--white);cursor:pointer;font-size:12px;">→</button>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
function toggleStatus(id) {
  if (confirm('Are you sure you want to change the status?')) {
    fetch('toggle-admin-status.php?id=' + id)
      .then(r => r.json())
      .then(d => {
        if (d.success) {
          location.reload();
        } else {
          alert('Failed to update status');
        }
      })
      .catch(e => alert('Error: ' + e));
  }
}

function deleteAdmin(id) {
  if (confirm('Are you sure you want to delete this admin user? This action cannot be undone.')) {
    fetch('delete-admin.php?id=' + id)
      .then(r => r.json())
      .then(d => {
        if (d.success) {
          location.reload();
        } else {
          alert('Failed to delete admin user');
        }
      })
      .catch(e => alert('Error: ' + e));
  }
}
</script>
</body>
</html>