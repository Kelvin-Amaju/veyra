<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#092d62">
    <title>Help &amp; support · Veyra</title>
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
                        <span class="eyebrow">WE’RE HERE FOR YOU</span>
                        <h1>Help &amp; support</h1>
                        <p>Find answers or talk to our support team.</p>
                    </div>
                </div>
                <div class="support-grid">
                    <a class="support-card" href="#"><i class="bi bi-chat-dots"></i><b>Live chat</b><span>Chat with our support team</span><small>Available during support hours</small></a>
                    <a class="support-card" href="#"><i class="bi bi-envelope"></i><b>Email support</b><span>Send us a message</span><small>Support form</small></a>
                    <a class="support-card" href="#"><i class="bi bi-journal-text"></i><b>Help centre</b><span>Browse common questions</span><small>Guides and FAQs</small></a>
                </div>
                <section class="content-card mt-4">
                    <div class="section-head">
                        <h3>Frequently asked questions</h3>
                    </div>
                    <div class="faq">
                        <details open>
                            <summary>How long do transfers take?</summary>
                            <p>Transfers are designed to be processed promptly. Actual timing depends on the receiving bank and payment network.</p>
                        </details>
                        <details>
                            <summary>What should I do if a transfer fails?</summary>
                            <p>Check your transaction history and reference, then contact support if the status does not update.</p>
                        </details>
                        <details>
                            <summary>Is my money safe with Veyra?</summary>
                            <p>Your money and personal information are protected with multiple layers of security, including PIN authorisation and transaction monitoring.</p>
                        </details>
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
