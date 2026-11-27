<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#092d62">
    <title>Transfer complete · Veyra</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>

<body class="flow-body">
    <main class="center-flow success-flow">
        <div class="success-check">
            <i class="bi bi-check-lg"></i>
        </div>
        <span class="eyebrow">TRANSFER SUCCESSFUL</span>
        <h1>Money sent!</h1>
        <p>Your transfer has been completed successfully.</p>
        <div class="receipt-card">
            <span>AMOUNT SENT</span>
            <strong id="success-amount">₦0.00</strong>
            <div class="receipt-line">
                <span>Recipient</span>
                <b id="success-recipient">Recipient</b>
            </div>
            <div class="receipt-line">
                <span>Reference</span>
                <b>Pending</b>
            </div>
        </div>
        <a class="btn btn-primary btn-lg w-100" href="../dashboard/transaction.php">View receipt <i class="bi bi-arrow-right ms-2"></i></a>
        <a class="text-link mt-3" href="../dashboard/index.php">Back to home</a>
    </main>
    <script src="../assets/js/app.js"></script>
</body>

</html>
