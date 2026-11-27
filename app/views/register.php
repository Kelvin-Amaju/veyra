<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#092d62">
    <title>Create account · Veyra</title>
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
                <span class="eyebrow">CREATE YOUR ACCOUNT</span>
                <h1>Start with Veyra</h1>
                <p>A few details and you’re ready to go.</p>
            </div>
            <form class="form-card" action="register.php" method="post">
                <?php if (!empty($error)): ?><div class="alert alert-danger py-2"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
                <label>Full name</label>
                <input class="form-control" name="name" placeholder="Enter your full name" required>
                <label>Email address</label>
                <input type="email" class="form-control" name="email" placeholder="Enter your email address" required>
                <label>Phone number</label>
                <div class="input-group"><span class="input-group-text">+234</span><input class="form-control" type="tel" name="phone" placeholder="801 234 5678" required></div>
                <label>Create password</label>
                <input class="form-control" type="password" name="password" placeholder="At least 8 characters" required>
                <button class="btn btn-primary btn-lg w-100 mt-4" type="submit">Create account <i class="bi bi-arrow-right ms-2"></i></button>
            </form>
            <div class="auth-switch">Already registered? <a href="login.php">Sign in</a></div>
        </div>
        <div class="auth-side-note"><i class="bi bi-shield-lock"></i><span>Your money and personal information are protected with multiple layers of security.</span></div>
    </main>
    <script src="assets/js/app.js"></script>
</body>

</html>
