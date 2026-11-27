<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#092d62">
    <title>Recipient details · Veyra</title>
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
                        <span class="eyebrow">RECIPIENT</span>
                        <h1>Recipient details</h1>
                        <p>Enter the account you want to send to.</p>
                    </div>
                </div>
                <section class="content-card narrow-card">
                    <div class="stepper">
                        <div class="step done"><span>1</span><small>Amount</small></div>
                        <i></i>
                        <div class="step active"><span>2</span><small>Recipient</small></div>
                        <i></i>
                        <div class="step"><span>3</span><small>Review</small></div>
                    </div>
                    <div class="selected-bank">
                        <span class="bank-logo bank-1" id="selected-bank-logo">G</span>
                        <div>
                            <b id="selected-bank-name">Select a bank</b>
                            <small>Destination bank</small>
                        </div>
                        <a href="banks.php">Change</a>
                    </div>
                    <form action="confirmation.php">
                        <label class="field-label">Account number</label>
                        <input class="form-control" id="account-number" name="account" inputmode="numeric" maxlength="10" placeholder="Enter 10-digit account number" required>
                        <div class="account-resolve" id="account-resolve"><i class="bi bi-check-circle-fill"></i> Account details verified</div>
                        <label class="field-label mt-4">Recipient name</label>
                        <input class="form-control" id="recipient-name" name="recipient" placeholder="Recipient name" required>
                        <label class="field-label mt-4">Narration <span class="optional">Optional</span></label>
                        <input class="form-control" name="narration" placeholder="Transfer description">
                        <button class="btn btn-primary btn-lg w-100 mt-4" type="submit">Review transfer <i class="bi bi-arrow-right ms-2"></i></button>
                    </form>
                </section>
            </main>
            <?php include VIEW_PATH . '/partials/footer.php'; ?>
        </div>
    </div>
    <?php include VIEW_PATH . '/partials/bottom-nav.php'; ?>
    <script src="../assets/js/app.js"></script>
</body>

</html>
