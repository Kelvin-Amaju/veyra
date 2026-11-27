<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#092d62">
    <title>Security · Veyra</title>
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
                        <span class="eyebrow">PROTECTION</span>
                        <h1>Security</h1>
                        <p>Keep your Veyra account safe.</p>
                    </div>
                </div>
                <div class="content-card settings-list">
                    <div class="settings-row">
                        <span class="settings-icon"><i class="bi bi-fingerprint"></i></span>
                        <span><b>Biometric login</b><small>Use your device biometrics to sign in</small></span>
                        <label class="switch"><input type="checkbox" checked><span></span></label>
                    </div>
                    <a href="#">
                        <span class="settings-icon"><i class="bi bi-key"></i></span>
                        <span><b>Change transaction PIN</b><small>Update your 4-digit payment PIN</small></span>
                        <i class="bi bi-chevron-right"></i>
                    </a>
                    <a href="#">
                        <span class="settings-icon"><i class="bi bi-lock"></i></span>
                        <span><b>Change password</b><small>Update your sign-in password</small></span>
                        <i class="bi bi-chevron-right"></i>
                    </a>
                    <div class="settings-row">
                        <span class="settings-icon"><i class="bi bi-phone"></i></span>
                        <span><b>Login alerts</b><small>Get notified about new sign-ins</small></span>
                        <label class="switch"><input type="checkbox" checked><span></span></label>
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
