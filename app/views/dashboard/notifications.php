<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#092d62">
    <title>Notifications · Veyra</title>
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
                        <span class="eyebrow">UPDATES</span>
                        <h1>Notifications</h1>
                        <p>You’re all caught up.</p>
                    </div>
                    <button class="btn btn-outline-primary">Mark all read</button>
                </div>
                <div class="content-card notification-list">
                    <div class="notice-item">
                        <span class="notice-icon green"><i class="bi bi-check-circle"></i></span>
                        <div>
                            <b>Account update</b>
                            <p>Your account is ready.</p>
                            <small>Now</small>
                        </div>
                        <i class="unread-dot"></i>
                    </div>
                    <div class="notice-item">
                        <span class="notice-icon blue"><i class="bi bi-wallet2"></i></span>
                        <div>
                            <b>Wallet activity</b>
                            <p>Account activity will appear here.</p>
                            <small>Now</small>
                        </div>
                    </div>
                    <div class="notice-item">
                        <span class="notice-icon orange"><i class="bi bi-shield-check"></i></span>
                        <div>
                            <b>Security reminder</b>
                            <p>Keep your PIN private. Veyra will never ask you to share it.</p>
                            <small>Now</small>
                        </div>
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
