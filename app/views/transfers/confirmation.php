<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#092d62">
    <title>Review transfer · Veyra</title>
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
                        <span class="eyebrow">REVIEW</span>
                        <h1>Confirm transfer</h1>
                        <p>Check the details before you continue.</p>
                    </div>
                </div>
                <section class="content-card narrow-card">
                    <div class="stepper">
                        <div class="step done"><span>1</span><small>Amount</small></div>
                        <i></i>
                        <div class="step done"><span>2</span><small>Recipient</small></div>
                        <i></i>
                        <div class="step active"><span>3</span><small>Review</small></div>
                    </div>
                    <div class="review-amount">
                        <span>YOU ARE SENDING</span>
                        <strong id="review-amount">₦0.00</strong>
                        <small>Transfer fee: ₦10.00</small>
                    </div>
                    <div class="review-details">
                        <div><span>Recipient</span><b id="review-recipient">Recipient</b></div>
                        <div><span>Bank</span><b id="review-bank">Selected bank</b></div>
                        <div><span>Account number</span><b id="review-account">—</b></div>
                        <div><span>Total debit</span><b id="review-total">₦10.00</b></div>
                    </div>
                    <div class="secure-note"><i class="bi bi-shield-check"></i><span>Please confirm the recipient details before proceeding. Transfers may not be reversible.</span></div>
                    <a class="btn btn-primary btn-lg w-100 mt-4" href="pin.php">Confirm and continue <i class="bi bi-arrow-right ms-2"></i></a>
                    <a class="text-link d-block text-center mt-3" href="index.php">Cancel transfer</a>
                </section>
            </main>
            <?php include VIEW_PATH . '/partials/footer.php'; ?>
        </div>
    </div>
    <?php include VIEW_PATH . '/partials/bottom-nav.php'; ?>
    <script src="../assets/js/app.js"></script>
</body>

</html>
