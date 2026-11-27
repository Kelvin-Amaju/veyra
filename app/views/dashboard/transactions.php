<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#092d62">
    <title>Transactions · Veyra</title>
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
                        <span class="eyebrow">YOUR ACTIVITY</span>
                        <h1>Transactions</h1>
                        <p>Track and manage your account activity.</p>
                    </div>
                    <button class="btn btn-outline-primary" onclick="window.print()"><i class="bi bi-download"></i> Export</button>
                </div>
                <div class="content-card">
                    <div class="filter-row">
                        <input class="form-control" id="transaction-search" placeholder="Search transactions...">
                        <select class="form-select">
                            <option>All transactions</option>
                            <option>Money in</option>
                            <option>Money out</option>
                        </select>
                        <select class="form-select">
                            <option>Last 30 days</option>
                            <option>This month</option>
                            <option>Last 3 months</option>
                        </select>
                    </div>
                    <div class="empty-hint">
                        <i class="bi bi-clock-history"></i>
                        <span>No transactions to display.</span>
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
