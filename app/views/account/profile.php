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
                <?php if (!empty($message)): ?><div class="alert alert-success py-2"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
                <?php if (!empty($error)): ?><div class="alert alert-danger py-2"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
                <div class="content-card profile-card">
                    <?php
                    $profileName = (string) ($user['name'] ?? 'Account holder');
                    $parts = preg_split('/\s+/', trim($profileName), -1, PREG_SPLIT_NO_EMPTY) ?: [];
                    $profileInitials = count($parts) >= 2
                        ? strtoupper(substr($parts[0], 0, 1) . substr($parts[count($parts) - 1], 0, 1))
                        : strtoupper(substr($profileName, 0, 1));
                    ?>
                    <div class="profile-cover"></div>
                    <div class="profile-avatar"><?= htmlspecialchars($profileInitials ?: '—', ENT_QUOTES, 'UTF-8') ?></div>
                    <h3><?= htmlspecialchars($profileName, ENT_QUOTES, 'UTF-8') ?></h3>
                    <p><?= htmlspecialchars((string) ($user['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
                    <span class="status-pill <?= ($user['status'] ?? '') === 'active' ? 'success-pill' : '' ?>"><?= htmlspecialchars(ucfirst((string) ($user['status'] ?? 'inactive')), ENT_QUOTES, 'UTF-8') ?> account</span>

                    <form class="profile-form" action="profile.php" method="post">
                        <input type="hidden" name="action" value="update">
                        <div class="row g-3 mt-3">
                            <div class="col-md-6"><label class="field-label">Full name</label><input class="form-control" name="name" value="<?= htmlspecialchars($profileName, ENT_QUOTES, 'UTF-8') ?>" disabled required></div>
                            <div class="col-md-6"><label class="field-label">Email address</label><input type="email" class="form-control" name="email" value="<?= htmlspecialchars((string) ($user['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" disabled required></div>
                            <div class="col-md-6"><label class="field-label">Phone number</label><input class="form-control" name="phone" value="<?= htmlspecialchars((string) ($user['phone'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" disabled></div>
                            <div class="col-md-6"><label class="field-label">Account type</label><input class="form-control" value="Personal" disabled></div>
                        </div>
                        <button class="btn btn-primary mt-4 d-none" id="save-profile" type="submit"><i class="bi bi-check2"></i> Save changes</button>
                    </form>

                    <form action="profile.php" method="post" class="mt-4" onsubmit="return confirm('Delete this account permanently?');">
                        <input type="hidden" name="action" value="delete">
                        <button class="btn btn-outline-danger" type="submit"><i class="bi bi-trash"></i> Delete account</button>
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
