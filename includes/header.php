<?php
/**
 * includes/header.php
 * Usage: include __DIR__ . '/includes/header.php';
 *
 * Set these variables before including:
 *   $pageTitle  = 'Dashboard';   // shown in topbar
 */
$pageTitle  = $pageTitle  ?? 'Admin';
$adminUser  = $_SESSION['cms_admin_user'] ?? 'Admin';
$avatarChar = strtoupper(substr($adminUser, 0, 1));
?>

<header class="topbar">
    <div class="topbar-left">
        <button class="hamburger" onclick="toggleSidebar()" aria-label="Toggle menu">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2.2">
                <line x1="3" y1="6"  x2="21" y2="6"/>
                <line x1="3" y1="12" x2="21" y2="12"/>
                <line x1="3" y1="18" x2="21" y2="18"/>
            </svg>
        </button>
        <span class="topbar-title"><?= htmlspecialchars($pageTitle) ?></span>
    </div>

    <div class="topbar-right">
        <span class="topbar-user">
            Welcome, <?= htmlspecialchars($adminUser) ?>
        </span>
        <a href="logout.php" class="btn-logout">Logout</a>
        <div class="topbar-avatar"><?= $avatarChar ?></div>
    </div>
</header>