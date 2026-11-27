<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#092d62">
    <title>Withdraw · Veyra</title>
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
                        <span class="eyebrow">WALLET</span>
                        <h1>Withdraw</h1>
                        <p>Move money from Veyra to your bank account.</p>
                    </div>
                </div>
                <div class="content-card narrow-card">
                    <div class="form-icon empty-hint" style="padding-bottom:0">
                        <i class="bi bi-bank"></i>
                    </div>
                    <form action="../dashboard/index.php">
                        <label class="field-label">Amount</label>
                        <div class="amount-input">
                            <span>₦</span>
                            <input type="number" min="100" name="amount" inputmode="decimal" placeholder="0.00" required>
                        </div>
                        <label class="field-label mt-4">Destination bank</label>
                        <select class="form-select" name="bank">
                            <option value="">Select destination bank</option>
                            <option>Access Bank</option>
                            <option>GTBank</option>
                            <option>First Bank</option>
                            <option>Zenith Bank</option>
                            <option>United Bank for Africa</option>
                        </select>
                        <div class="available-balance mt-3"><span>Available balance</span><b>₦0.00</b></div>
                        <button class="btn btn-primary btn-lg w-100 mt-4" type="submit">Continue to withdraw <i class="bi bi-arrow-right ms-2"></i></button>
                    </form>
                </div>
            </main>
            <?php include VIEW_PATH . '/partials/footer.php'; ?>
        </div>
    </div>
    <?php include VIEW_PATH . '/partials/bottom-nav.php'; ?>
    <script src="../assets/js/app.js"></script>
</body>

</html>
