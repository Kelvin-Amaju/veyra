<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#092d62">
    <title>My profile · Veyra</title>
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
                        <span class="eyebrow">ACCOUNT</span>
                        <h1>My profile</h1>
                        <p>Manage your personal information.</p>
                    </div>
                    <button class="btn btn-outline-primary" id="edit-profile"><i class="bi bi-pencil"></i> Edit</button>
                </div>
                <div class="content-card profile-card">
                    <div class="profile-cover"></div>
                    <div class="profile-avatar">AO</div>
                    <h3>Account holder</h3>
                    <p>Personal account</p>
                    <span class="status-pill">Account status</span>
                    <form class="profile-form">
                        <div class="row g-3 mt-3">
                            <div class="col-md-6"><label class="field-label">Full name</label><input class="form-control" placeholder="Full name" disabled></div>
                            <div class="col-md-6"><label class="field-label">Email address</label><input type="email" class="form-control" placeholder="Email address" disabled></div>
                            <div class="col-md-6"><label class="field-label">Phone number</label><input class="form-control" placeholder="Phone number" disabled></div>
                            <div class="col-md-6"><label class="field-label">Date of birth</label><input class="form-control" placeholder="Date of birth" disabled></div>
                            <div class="col-md-6"><label class="field-label">Account type</label><input class="form-control" value="Personal" disabled></div>
                            <div class="col-md-6"><label class="field-label">Country</label><input class="form-control" placeholder="Country" disabled></div>
                        </div>
                    </form>
                </div>
            </main>
            <?php include VIEW_PATH . '/partials/footer.php'; ?>
        </div>
    </div>
    <?php include VIEW_PATH . '/partials/bottom-nav.php'; ?>
    <script src="../assets/js/app.js"></script>
</body>

</html>
