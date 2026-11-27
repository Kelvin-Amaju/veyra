<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#092d62">
    <title>Overview · Veyra</title>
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
                
                <div class="dashboard-grid">
                    <section class="balance-card">
                        <div class="balance-top">
                            <span>Total balance</span>
                            <button class="balance-eye" id="toggle-balance" type="button" aria-label="Toggle balance"><i class="bi bi-eye"></i></button>
                        </div>
                        <div class="balance-amount" data-balance="₦0.00">₦0<span>.00</span></div>
                        <div class="balance-meta"><span><i class="bi bi-arrow-up-right"></i> 0.0%</span> compared to last month</div>
                        <div class="balance-card-bottom"><span>PERSONAL ACCOUNT</span><span>•••• ••••</span></div>
                        <div class="balance-decoration"></div>
                    </section>
                    <div class="quick-actions">
                        <div class="section-head">
                            <h3>Quick actions</h3>
                            <span>Shortcuts</span>
                        </div>
                        <div class="quick-grid">
                            <a href="../transfers/index.php"><i class="bi bi-arrow-up-right"></i><b>Send</b></a>
                            <a href="../wallet/fund.php"><i class="bi bi-plus-lg"></i><b>Add</b></a>
                            <a href="../wallet/withdraw.php"><i class="bi bi-arrow-down-left"></i><b>Withdraw</b></a>
                            <a href="transactions.php"><i class="bi bi-three-dots"></i><b>More</b></a>
                        </div>
                    </div>
                </div>
                <div class="stats-row">
                    <div class="stat-card"><span>Money in</span><b class="positive">₦0.00</b><small><i class="bi bi-arrow-down-left"></i> This month</small></div>
                    <div class="stat-card"><span>Money out</span><b>₦0.00</b><small><i class="bi bi-arrow-up-right"></i> This month</small></div>
                    <div class="stat-card"><span>Transactions</span><b>0</b><small><i class="bi bi-activity"></i> This month</small></div>
                </div>
                <section class="content-card mt-4">
                    <div class="section-head">
                        <div>
                            <h3>Recent transactions</h3>
                            <p>Your latest account activity</p>
                        </div>
                        <a href="transactions.php" class="view-all">View all <i class="bi bi-arrow-right"></i></a>
                    </div>
                    <div class="empty-hint">
                        <i class="bi bi-clock-history"></i>
                        <span>No transactions to display.</span>
                    </div>
                </section>
            </main>
            <?php include VIEW_PATH . '/partials/footer.php'; ?>
        </div>
    </div>
    <?php include VIEW_PATH . '/partials/bottom-nav.php'; ?>
    <script src="../assets/js/app.js"></script>
</body>

</html>
