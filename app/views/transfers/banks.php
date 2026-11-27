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
                    <div class="bank-list">
                        <a class="bank-option" data-bank="Access Bank" href="recipient.php"><span class="bank-logo bank-0">A</span><b>Access Bank</b><i class="bi bi-chevron-right"></i></a>
                        <a class="bank-option" data-bank="GTBank" href="recipient.php"><span class="bank-logo bank-1">G</span><b>GTBank</b><i class="bi bi-chevron-right"></i></a>
                        <a class="bank-option" data-bank="First Bank" href="recipient.php"><span class="bank-logo bank-2">F</span><b>First Bank</b><i class="bi bi-chevron-right"></i></a>
                        <a class="bank-option" data-bank="Zenith Bank" href="recipient.php"><span class="bank-logo bank-3">Z</span><b>Zenith Bank</b><i class="bi bi-chevron-right"></i></a>
                        <a class="bank-option" data-bank="United Bank for Africa" href="recipient.php"><span class="bank-logo bank-4">U</span><b>United Bank for Africa</b><i class="bi bi-chevron-right"></i></a>
                        <a class="bank-option" data-bank="Fidelity Bank" href="recipient.php"><span class="bank-logo bank-1">F</span><b>Fidelity Bank</b><i class="bi bi-chevron-right"></i></a>
                        <a class="bank-option" data-bank="Stanbic IBTC" href="recipient.php"><span class="bank-logo bank-0">S</span><b>Stanbic IBTC</b><i class="bi bi-chevron-right"></i></a>
                        <a class="bank-option" data-bank="Sterling Bank" href="recipient.php"><span class="bank-logo bank-3">S</span><b>Sterling Bank</b><i class="bi bi-chevron-right"></i></a>
                        <a class="bank-option" data-bank="Kuda Bank" href="recipient.php"><span class="bank-logo bank-2">K</span><b>Kuda Bank</b><i class="bi bi-chevron-right"></i></a>
                        <a class="bank-option" data-bank="Opay" href="recipient.php"><span class="bank-logo bank-4">O</span><b>Opay</b><i class="bi bi-chevron-right"></i></a>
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
