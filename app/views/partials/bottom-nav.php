<nav class="mobile-bottom-nav">
  <?php $prefix = $layout_prefix ?? '../'; $current = $active_page ?? ''; ?>
  <a class="nav-item <?= $current === 'home' ? 'active' : '' ?>" href="<?= $prefix ?>dashboard/index.php"><span class="nav-icon"><i class="bi bi-grid-1x2"></i></span><span>Home</span></a>
  <a class="nav-item <?= in_array($current, ['transfer', 'banks', 'recipient', 'confirm', 'pin', 'payment', 'success'], true) ? 'active' : '' ?>" href="<?= $prefix ?>transfers/index.php"><span class="nav-icon"><i class="bi bi-arrow-left-right"></i></span><span>Send</span></a>
  <a class="nav-item <?= in_array($current, ['history', 'transaction', 'beneficiaries', 'notifications'], true) ? 'active' : '' ?>" href="<?= $prefix ?>dashboard/transactions.php"><span class="nav-icon"><i class="bi bi-clock-history"></i></span><span>Activity</span></a>
  <a class="nav-item <?= in_array($current, ['profile', 'settings', 'security', 'support'], true) ? 'active' : '' ?>" href="<?= $prefix ?>account/profile.php"><span class="nav-icon"><i class="bi bi-person"></i></span><span>Profile</span></a>
</nav>
