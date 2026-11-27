<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#092d62">
    <title>Verify phone · Veyra</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body class="flow-body">
    <main class="auth-layout">
        <div class="auth-brand">
            <a href="welcome.php" class="brand-mini"><span class="mini-mark">V</span> veyra<span>.</span></a>
            <span class="secure-label"><i class="bi bi-lock-fill"></i> YOUR ACCOUNT IS PROTECTED</span>
        </div>
        <div class="auth-content">
            <div class="auth-heading">
                <span class="eyebrow">ONE MORE STEP</span>
                <h1>Verify your number</h1>
                <p>Enter the 6-digit code sent to your phone.</p>
            </div>
            <form class="form-card" action="dashboard/index.php" method="get">
                <div class="otp-inputs">
                    <input maxlength="1" inputmode="numeric" aria-label="Digit 1">
                    <input maxlength="1" inputmode="numeric" aria-label="Digit 2">
                    <input maxlength="1" inputmode="numeric" aria-label="Digit 3">
                    <input maxlength="1" inputmode="numeric" aria-label="Digit 4">
                    <input maxlength="1" inputmode="numeric" aria-label="Digit 5">
                    <input maxlength="1" inputmode="numeric" aria-label="Digit 6">
                </div>
                <p class="muted-small mt-3">Enter the verification code sent to your phone.</p>
                <button class="btn btn-primary btn-lg w-100 mt-4" type="submit">Verify and continue <i class="bi bi-arrow-right ms-2"></i></button>
            </form>
            <div class="auth-switch">Didn’t receive a code? <a href="#" id="resend-code">Resend code</a></div>
        </div>
        <div class="auth-side-note">
            <i class="bi bi-shield-lock"></i><span>Your account verification is protected.</span>
        </div>
    </main>
    <script src="assets/js/app.js"></script>
</body>

</html>
