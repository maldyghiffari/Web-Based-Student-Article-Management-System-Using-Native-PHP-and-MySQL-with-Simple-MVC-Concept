<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Artikel Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-background">
<div class="login-page d-flex align-items-center justify-content-center min-vh-100">
    <div class="card shadow-lg rounded-4 login-card">
        <div class="login-card-top text-center py-4">
            <div class="login-icon">🔒</div>
            <h2 class="mb-1 text-white">LOGIN ADMIN</h2>
            <p class="text-white-75 mb-0">Sistem Manajemen Artikel</p>
        </div>
        <div class="card-body p-4">
            <?php if ($errorLogin): ?>
                <div class="alert alert-danger text-center mb-4"><?= htmlspecialchars($errorLogin) ?></div>
            <?php endif; ?>
            <form method="post" action="index.php?page=login">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="admin" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="12345" required>
                </div>
                <button type="submit" name="login" class="btn btn-primary w-100">LOGIN</button>
            </form>
            <div class="mt-4 text-muted small text-center">
                Username: <strong>admin</strong> | Password: <strong>12345</strong>
            </div>
        </div>
    </div>
</div>
</body>
</html>
