<?php
/**
 * sidebar.php — shared sidebar include
 * Usage: <?php include_once __DIR__ . '/sidebar.php'; ?>
 * Requires $activePage to be set before include, e.g. $activePage = 'dashboard';
 * Values: 'dashboard' | 'transactions' | 'invoices' | 'admin'
 */
$activePage = $activePage ?? '';

// Get user role from database
$userRole = 'sub_admin'; // default role
if (isset($_SESSION['cms_admin_id'])) {
	try {
		// Load config
		$config = require __DIR__ . '/config/config.php';
		// Assuming you have a database connection available
		$conn = new mysqli($config['DB_HOST'], $config['DB_USER'], $config['DB_PASSWORD'], $config['DB_NAME']);
		if (!$conn->connect_error) {
			$result = $conn->query("SELECT role FROM admin_users WHERE id = '" . intval($_SESSION['cms_admin_id']) . "' LIMIT 1");
			if ($result && $row = $result->fetch_assoc()) {
				$userRole = $row['role'];
			}
			$conn->close();
		}
	} catch (Exception $e) {
		// Fallback to default role if query fails
	}
}
?>
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:199;"></div>
<aside class="sidebar" id="sidebar" style="width:210px;background:#1a237e;min-height:100vh;position:fixed;left:0;top:0;display:flex;flex-direction:column;z-index:200;transition:transform .3s;">
  <div class="sidebar-logo" style="padding:14px 16px 12px;border-bottom:1px solid rgba(255,255,255,.12);">
    <span style="color:#fff;font-size:15px;font-weight:700;">Members Payment</span>
    <small style="display:block;color:rgba(255,255,255,.55);font-size:10px;margin-top:2px;">Admin Dashboard</small>
  </div>
  <nav style="flex:1;padding:10px 0;">
    <a class="nav-item <?= $activePage === 'dashboard' ? 'active' : '' ?>" href="dashboard.php" style="display:flex;align-items:center;gap:10px;padding:9px 16px;color:rgba(255,255,255,.72);text-decoration:none;font-size:13px;font-weight:500;border-left:3px solid <?= $activePage === 'dashboard' ? '#42a5f5' : 'transparent' ?>;background:<?= $activePage === 'dashboard' ? 'rgba(255,255,255,.12)' : 'transparent' ?>;transition:all .2s;">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;flex-shrink:0;color:<?= $activePage === 'dashboard' ? '#fff' : 'rgba(255,255,255,.72)' ?>;"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
      <span style="color:<?= $activePage === 'dashboard' ? '#fff' : 'rgba(255,255,255,.72)' ?>;">Dashboard</span>
    </a>
    <a class="nav-item <?= $activePage === 'transactions' ? 'active' : '' ?>" href="transactions.php" style="display:flex;align-items:center;gap:10px;padding:9px 16px;color:rgba(255,255,255,.72);text-decoration:none;font-size:13px;font-weight:500;border-left:3px solid <?= $activePage === 'transactions' ? '#42a5f5' : 'transparent' ?>;background:<?= $activePage === 'transactions' ? 'rgba(255,255,255,.12)' : 'transparent' ?>;transition:all .2s;">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;flex-shrink:0;color:<?= $activePage === 'transactions' ? '#fff' : 'rgba(255,255,255,.72)' ?>;"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
      <span style="color:<?= $activePage === 'transactions' ? '#fff' : 'rgba(255,255,255,.72)' ?>;">Transactions</span>
    </a>
    <a class="nav-item <?= $activePage === 'invoices' ? 'active' : '' ?>" href="invoices.php" style="display:flex;align-items:center;gap:10px;padding:9px 16px;color:rgba(255,255,255,.72);text-decoration:none;font-size:13px;font-weight:500;border-left:3px solid <?= $activePage === 'invoices' ? '#42a5f5' : 'transparent' ?>;background:<?= $activePage === 'invoices' ? 'rgba(255,255,255,.12)' : 'transparent' ?>;transition:all .2s;">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;flex-shrink:0;color:<?= $activePage === 'invoices' ? '#fff' : 'rgba(255,255,255,.72)' ?>;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
      <span style="color:<?= $activePage === 'invoices' ? '#fff' : 'rgba(255,255,255,.72)' ?>;">Invoices</span>
    </a>
    <?php if ($userRole === 'super_admin'): ?>
    <a class="nav-item <?= $activePage === 'admin' ? 'active' : '' ?>" href="members.php" style="display:flex;align-items:center;gap:10px;padding:9px 16px;color:rgba(255,255,255,.72);text-decoration:none;font-size:13px;font-weight:500;border-left:3px solid <?= $activePage === 'admin' ? '#42a5f5' : 'transparent' ?>;background:<?= $activePage === 'admin' ? 'rgba(255,255,255,.12)' : 'transparent' ?>;transition:all .2s;">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;flex-shrink:0;color:<?= $activePage === 'admin' ? '#fff' : 'rgba(255,255,255,.72)' ?>;"><circle cx="9" cy="7" r="4"/><path d="M17 21v-2a4 4 0 0 0-4-4H5"/></svg>
      <span style="color:<?= $activePage === 'admin' ? '#fff' : 'rgba(255,255,255,.72)' ?>;">Admin Management</span>
    </a>
    <?php endif; ?>
  </nav>
  <div class="sidebar-footer" style="padding:12px 16px;border-top:1px solid rgba(255,255,255,.12);color:rgba(255,255,255,.5);font-size:10.5px;">RWITC Admin Payment Gateway</div>
</aside>