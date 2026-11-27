<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#092d62">
    <title>Choose bank · Veyra</title>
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
                        <h1>Choose bank</h1>
                        <p>Select the destination bank.</p>
                    </div>
                </div>
                <section class="content-card transfer-card">
                    <div class="stepper">
                        <div class="step done"><span>1</span><small>Amount</small></div>
                        <i></i>
                        <div class="step active"><span>2</span><small>Recipient</small></div>
                        <i></i>
                        <div class="step"><span>3</span><small>Review</small></div>
                    </div>
                    <input class="form-control bank-search mb-3" id="bank-search" placeholder="Search banks...">
                    <div class="bank-list" id="bank-list">
                        <div class="bank-loading"><span class="spinner"></span> Loading Nigerian banks…</div>
                    </div>
                    <div class="info-box mt-3 d-none" id="bank-error"><i class="bi bi-exclamation-circle"></i> <span></span>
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
