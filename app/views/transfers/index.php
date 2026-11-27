<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#092d62">
    <title>Send money · Veyra</title>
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
                        <span class="eyebrow">PAYMENTS</span>
                        <h1>Send money</h1>
                        <p>Move money securely to any Nigerian bank account.</p>
                    </div>
                    <a class="btn btn-outline-primary" href="../dashboard/beneficiaries.php"><i class="bi bi-people"></i> Saved</a>
                </div>
                <div class="transfer-layout">
                    <section class="content-card transfer-card">
                        <div class="stepper">
                            <div class="step active"><span>1</span><small>Amount</small></div>
                            <i></i>
                            <div class="step"><span>2</span><small>Recipient</small></div>
                            <i></i>
                            <div class="step"><span>3</span><small>Review</small></div>
                        </div>
                        <form action="banks.php">
                            <label class="field-label">How much do you want to send?</label>
                            <div class="amount-input">
                                <span>₦</span>
                                <input id="transfer-amount" name="amount" type="number" min="100" inputmode="decimal" placeholder="0.00" required>
                            </div>
                            <div class="amount-suggestions">
                                <button type="button" data-amount="5000">₦5,000</button>
                                <button type="button" data-amount="10000">₦10,000</button>
                                <button type="button" data-amount="25000">₦25,000</button>
                                <button type="button" data-amount="50000">₦50,000</button>
                            </div>
                            <label class="field-label mt-4">Description <span class="optional">Optional</span></label>
                            <input class="form-control" name="description" placeholder="What is this transfer for?">
                            <div class="available-balance"><span>Available balance</span><b>₦0.00</b></div>
                            <button class="btn btn-primary btn-lg w-100 mt-4" type="submit">Continue <i class="bi bi-arrow-right ms-2"></i></button>
                        </form>
                    </section>
                </div>
            </main>
            <?php include VIEW_PATH . '/partials/footer.php'; ?>
        </div>
    </div>
    <?php include VIEW_PATH . '/partials/bottom-nav.php'; ?>
    <script src="../assets/js/app.js"></script>
</body>

</html>
