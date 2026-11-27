<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#092d62">
    <title>Enter PIN · Veyra</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>

<body class="flow-body">
    <main class="center-flow">
        <a class="brand-mini" href="../dashboard/index.php"><span class="mini-mark">V</span> veyra<span>.</span></a>
        <div class="flow-icon">
            <i class="bi bi-shield-lock"></i>
        </div>
        <span class="eyebrow">AUTHORISE TRANSACTION</span>
        <h1>Enter your PIN</h1>
        <p>Confirm this transfer with your 4-digit transaction PIN.</p>
        <form action="payment.php">
            <div class="pin-dots">
                <input maxlength="1" inputmode="numeric" aria-label="PIN digit 1">
                <input maxlength="1" inputmode="numeric" aria-label="PIN digit 2">
                <input maxlength="1" inputmode="numeric" aria-label="PIN digit 3">
                <input maxlength="1" inputmode="numeric" aria-label="PIN digit 4">
            </div>
            <button class="btn btn-primary btn-lg w-100 mt-4" type="submit">Continue <i class="bi bi-arrow-right ms-2"></i></button>
        </form>
        <a class="text-link mt-3" href="../account/security.php">Forgot PIN?</a>
    </main>
    <script src="../assets/js/app.js"></script>
</body>

</html>
