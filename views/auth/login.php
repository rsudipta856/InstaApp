<?php
$errors = $errors ?? [];
$success = $success ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk &mdash; InstaApp</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="auth-page">

<?php if ($success): ?>
<div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3" style="z-index:1055">
    <div class="toast border-0 bg-success text-white" id="successToast">
        <div class="d-flex">
            <div class="toast-body">
                <i class="bi bi-check-circle-fill me-1"></i>
                <?= htmlspecialchars($success) ?>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="auth-card">
    <div class="card">
        <div class="card-body">
            <div class="auth-logo">
                <i class="bi bi-camera-fill"></i>
                <h1>InstaApp</h1>
                <p>Masuk untuk melanjutkan</p>
            </div>

            <?php if ($errors): ?>
                <div class="alert alert-danger py-2 px-3 small"><?= implode('<br>', $errors) ?></div>
            <?php endif; ?>

            <form method="post" action="/do-login">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" name="username" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Masuk</button>
            </form>

            <div class="auth-footer-text">
                Belum punya akun? <a href="/register">Daftar</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var toastEl = document.getElementById('successToast');
    if (toastEl) {
        new bootstrap.Toast(toastEl, { delay: 3500 }).show();
    }
});
</script>
</body>
</html>
