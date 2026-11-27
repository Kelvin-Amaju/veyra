<header class="topbar">
  <button class="mobile-menu" id="mobile-menu" type="button" aria-label="Open menu"><i class="bi bi-list"></i></button>
  <div class="breadcrumb-title"><b><?= htmlspecialchars($page_title ?? 'Veyra', ENT_QUOTES, 'UTF-8') ?></b></div>
  <div class="topbar-actions">
    <a href="<?= htmlspecialchars($layout_prefix ?? '../') ?>dashboard/notifications.php" class="icon-button notification-button" aria-label="Notifications"><i class="bi bi-bell"></i><span class="dot"></span></a>
    <a href="<?= htmlspecialchars($layout_prefix ?? '../') ?>account/profile.php" class="user-chip" aria-label="Profile">
      <span class="avatar">AO</span>
    </a>
  </div>
</header>
