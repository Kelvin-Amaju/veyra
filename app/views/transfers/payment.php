<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#092d62">
    <title>Processing · Veyra</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>

<body class="flow-body">
    <main class="center-flow">
        <div class="spinner-ring"></div>
        <span class="eyebrow">PLEASE WAIT</span>
        <h1>Processing payment</h1>
        <p>We’re securely processing your transfer. Please don’t close this page.</p>
        <div class="processing-note"><i class="bi bi-shield-check"></i> Your transaction is encrypted and secure</div>
    </main>
    <script>
        setTimeout(() => location.href = 'success.php', 2200);
    </script>
</body>

</html>
