<?php $prefix = $layout_prefix ?? '../'; $current = $active_page ?? ''; ?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-head">
        <a class="brand-mini" href="<?= $prefix ?>dashboard/index.php"><span class="mini-mark">V</span> veyra<span>.</span></a>
        <button class="sidebar-close" id="sidebar-close" type="button" aria-label="Close menu"><i class="bi bi-x-lg"></i></button>
    </div>
    <div class="sidebar-label">MENU</div>
    <nav class="side-nav">
        <a class="nav-item <?= $current === 'home' ? 'active' : '' ?>" href="<?= $prefix ?>dashboard/index.php"><span class="nav-icon"><i class="bi bi-grid-1x2"></i></span><span>Overview</span></a>
        <a class="nav-item <?= in_array($current, ['transfer', 'banks', 'recipient', 'confirm', 'pin', 'payment', 'success'], true) ? 'active' : '' ?>" href="<?= $prefix ?>transfers/index.php"><span class="nav-icon"><i class="bi bi-arrow-left-right"></i></span><span>Transfers</span></a>
        <a class="nav-item <?= $current === 'beneficiaries' ? 'active' : '' ?>" href="<?= $prefix ?>dashboard/beneficiaries.php"><span class="nav-icon"><i class="bi bi-people"></i></span><span>Beneficiaries</span></a>
        <a class="nav-item <?= in_array($current, ['history', 'transaction'], true) ? 'active' : '' ?>" href="<?= $prefix ?>dashboard/transactions.php"><span class="nav-icon"><i class="bi bi-clock-history"></i></span><span>Transactions</span></a>
    </nav>
    <div class="sidebar-label mt-4">PREFERENCES</div>
    <nav class="side-nav">
        <a class="nav-item <?= $current === 'profile' ? 'active' : '' ?>" href="<?= $prefix ?>account/profile.php"><span class="nav-icon"><i class="bi bi-person"></i></span><span>My profile</span></a>
        <a class="nav-item <?= $current === 'settings' ? 'active' : '' ?>" href="<?= $prefix ?>account/settings.php"><span class="nav-icon"><i class="bi bi-sliders"></i></span><span>Settings</span></a>
        <a class="nav-item <?= $current === 'security' ? 'active' : '' ?>" href="<?= $prefix ?>account/security.php"><span class="nav-icon"><i class="bi bi-shield-lock"></i></span><span>Security</span></a>
        <a class="nav-item <?= $current === 'notifications' ? 'active' : '' ?>" href="<?= $prefix ?>dashboard/notifications.php"><span class="nav-icon"><i class="bi bi-bell"></i></span><span>Notifications</span></a>
        <a class="nav-item <?= $current === 'support' ? 'active' : '' ?>" href="<?= $prefix ?>account/support.php"><span class="nav-icon"><i class="bi bi-question-circle"></i></span><span>Help &amp; support</span></a>
    </nav>
    <div class="sidebar-bottom">
        <div class="help-card">
            <div class="help-icon"><i class="bi bi-headset"></i></div><b>Need a hand?</b>
            <p>We’re here whenever you need us.</p><a href="<?= $prefix ?>account/support.php">Get support <i class="bi bi-arrow-up-right"></i></a>
        </div>
        <a href="<?= $prefix ?>login.php" class="logout-link"><i class="bi bi-box-arrow-left"></i> Sign out</a>
    </div>
</aside>
<div class="sidebar-backdrop" id="sidebar-backdrop"></div>
