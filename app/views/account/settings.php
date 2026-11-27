<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#092d62">
    <title>Settings · Veyra</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>

<body class="app-body">
    <div class="app-shell">
        <?php include VIEW_PATH . '/partials/sidebar.php'; ?>
        <div class="main-column">
            <?php include VIEW_PATH . '/partials/header.php'; ?>
            <main class="page-content">
                <div class="page-heading">
                    <div>
                        <span class="eyebrow">PREFERENCES</span>
                        <h1>Settings</h1>
                        <p>Make Veyra work the way you like.</p>
                    </div>
                </div>
                <div class="content-card settings-list">
                    <a href="profile.php">
                        <span class="settings-icon"><i class="bi bi-person"></i></span>
                        <span><b>Personal information</b><small>Update your profile details</small></span>
                        <i class="bi bi-chevron-right"></i>
                    </a>
                    <a href="security.php">
                        <span class="settings-icon"><i class="bi bi-shield-lock"></i></span>
                        <span><b>Security and privacy</b><small>PIN, password and account security</small></span>
                        <i class="bi bi-chevron-right"></i>
                    </a>
                    <a href="../dashboard/notifications.php">
                        <span class="settings-icon"><i class="bi bi-bell"></i></span>
                        <span><b>Notifications</b><small>Choose what we notify you about</small></span>
                        <i class="bi bi-chevron-right"></i>
                    </a>
                    <div class="settings-row">
                        <span class="settings-icon"><i class="bi bi-eye"></i></span>
                        <span><b>Hide balance by default</b><small>Keep your balance private on screen</small></span>
                        <label class="switch"><input type="checkbox"><span></span></label>
                    </div>
                    <div class="settings-row">
                        <span class="settings-icon"><i class="bi bi-moon"></i></span>
                        <span><b>Appearance</b><small>Light interface</small></span>
                        <span class="setting-value">Light</span>
                    </div>
                </div>
            </main>
            <?php include VIEW_PATH . '/partials/footer.php'; ?>
        </div>
    </div>
    <?php include VIEW_PATH . '/partials/bottom-nav.php'; ?>
    <script src="../assets/js/app.js"></script>
</body>

</html>
