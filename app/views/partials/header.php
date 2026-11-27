<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

$userName = trim((string) ($_SESSION['user_name'] ?? ''));
$nameParts = preg_split('/\s+/', $userName, -1, PREG_SPLIT_NO_EMPTY) ?: [];

if (count($nameParts) >= 2) {
  $initials = strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[count($nameParts) - 1], 0, 1));
} elseif (count($nameParts) === 1) {
  $initials = strtoupper(substr($nameParts[0], 0, 1));
} else {
  $initials = '—';
}
?>
<header class="topbar">
  <button class="mobile-menu" id="mobile-menu" type="button" aria-label="Open menu">
    <i class="bi bi-list"></i></button>
  <div class="breadcrumb-title">
    <b><?= htmlspecialchars($page_title ?? 'Veyra', ENT_QUOTES, 'UTF-8') ?></b></div>
  <div class="topbar-actions">
    <a href="<?= htmlspecialchars($layout_prefix ?? '../') ?>dashboard/notifications.php" class="icon-button notification-button" aria-label="Notifications"><i class="bi bi-bell"></i><span class="dot"></span></a>
    <a href="<?= htmlspecialchars($layout_prefix ?? '../') ?>account/profile.php" class="user-chip" aria-label="<?= htmlspecialchars($userName !== '' ? $userName : 'Profile', ENT_QUOTES, 'UTF-8') ?>">
      <span class="avatar"><?= htmlspecialchars($initials, ENT_QUOTES, 'UTF-8') ?></span>
    </a>
  </div>
</header>