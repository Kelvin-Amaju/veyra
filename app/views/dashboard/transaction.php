<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#092d62">
    <title>Transaction details · Veyra</title>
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
                        <span class="eyebrow">TRANSACTION RECEIPT</span>
                        <h1>Transaction details</h1>
                    </div>
                    <a class="btn btn-outline-primary" href="transactions.php"><i class="bi bi-arrow-left"></i> Back</a>
                </div>
                <div class="content-card receipt-detail">
                    <div class="success-check small-check"><i class="bi bi-check-lg"></i></div>
                    <span class="status-pill">Successful</span>
                    <h2>₦0.00</h2>
                    <p>Transfer</p>
                    <hr>
                    <div class="review-details">
                        <div><span>Recipient</span><b>—</b></div>
                        <div><span>Bank</span><b>—</b></div>
                        <div><span>Account number</span><b>—</b></div>
                        <div><span>Reference</span><b>Pending</b></div>
                        <div><span>Transfer fee</span><b>₦0.00</b></div>
                        <div><span>Amount</span><b>₦0.00</b></div>
                    </div>
                    <a class="btn btn-primary w-100 mt-4" href="index.php">Back to dashboard</a>
                </div>
            </main>
            <?php include VIEW_PATH . '/partials/footer.php'; ?>
        </div>
    </div>
    <?php include VIEW_PATH . '/partials/bottom-nav.php'; ?>
    <script src="../assets/js/app.js"></script>
</body>

</html>
