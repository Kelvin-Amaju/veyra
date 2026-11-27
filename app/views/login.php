<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#092d62">
    <title>Sign in · Veyra</title>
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
                <span class="eyebrow">WELCOME BACK</span>
                <h1>Good to see you.</h1>
                <p>Sign in to continue to your account.</p>
            </div>
            <form class="form-card" action="login.php" method="post">
                <?php if (!empty($error)): ?><div class="alert alert-danger py-2"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
                <label>Email address</label>
                <input class="form-control" type="email" name="email" placeholder="you@example.com" required>
                <label>Password</label>
                <div class="password-wrap"><input class="form-control" type="password" name="password" placeholder="Enter your password" required><button type="button" class="password-toggle"><i class="bi bi-eye"></i></button></div>
                <div class="form-between"><label class="check-label"><input type="checkbox" name="remember"> Remember me</label><a href="#">Forgot password?</a></div>
                <button class="btn btn-primary btn-lg w-100 mt-4" type="submit">Sign in <i class="bi bi-arrow-right ms-2"></i></button>
            </form>
            <div class="auth-switch">New to Veyra? <a href="register.php">Create an account</a></div>
        </div>
        <div class="auth-side-note"><i class="bi bi-shield-lock"></i><span>Your money and personal information are protected with multiple layers of security.</span></div>
    </main>
    <script src="assets/js/app.js"></script>
</body>

</html>
