<?php
/**
 * topbar.php — shared topbar include
 * Usage: <?php include_once __DIR__ . '/topbar.php'; ?>
 * Requires $pageTitle to be set before include, e.g. $pageTitle = 'Dashboard';
 */
$pageTitle = $pageTitle ?? 'Admin';
?>
<header class="topbar" style="background:#ffffff;border-bottom:1px solid #e0e0e0;padding:0 16px;height:48px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;box-shadow:0 1px 4px rgba(0,0,0,.10);">
  <div class="topbar-left" style="display:flex;align-items:center;gap:10px;min-width:0;">
    <button class="hamburger" onclick="toggleSidebar()" style="display:none;background:none;border:none;cursor:pointer;padding:4px;color:#212121;flex-shrink:0;">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
    </button>
    <span class="topbar-title" style="font-size:13px;font-weight:600;white-space:nowrap;"><?= htmlspecialchars($pageTitle) ?></span>
  </div>
  <div class="topbar-right" style="display:flex;align-items:center;gap:8px;flex-shrink:0;">
    <span class="topbar-user" style="font-size:12px;color:#757575;font-weight:500;white-space:nowrap;">Welcome, <?= htmlspecialchars($_SESSION['cms_admin_user'] ?? 'Admin') ?></span>
    <a href="logout.php" style="background:none;border:1.5px solid #e0e0e0;color:#757575;font-size:11px;font-family:'Inter',sans-serif;padding:4px 9px;border-radius:6px;cursor:pointer;font-weight:500;text-decoration:none;display:inline-flex;align-items:center;transition:all .2s;" onmouseover="this.style.background='#ffebee';this.style.borderColor='#ef9a9a';this.style.color='#c62828';" onmouseout="this.style.background='none';this.style.borderColor='#e0e0e0';this.style.color='#757575';">Logout</a>
    <div style="width:28px;height:28px;border-radius:50%;background:#e53935;color:#fff;font-weight:700;font-size:11px;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><?= strtoupper(substr($_SESSION['cms_admin_user'] ?? 'A', 0, 1)) ?></div>
  </div>
</header>
<style>
@media(max-width:768px){
  .topbar .hamburger{display:flex!important;}
  .topbar .topbar-user{display:none!important;}
  .topbar{padding:0 12px!important;}
}
@media(max-width:480px){
  .topbar{height:46px!important;padding:0 10px!important;}
}
</style>
<script>
function toggleSidebar(){
  document.getElementById('sidebar').classList.toggle('open');
  document.getElementById('sidebarOverlay').classList.toggle('show');
}
function closeSidebar(){
  document.getElementById('sidebar').classList.remove('open');
  document.getElementById('sidebarOverlay').classList.remove('show');
}
</script>