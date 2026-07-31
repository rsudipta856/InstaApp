<?php
$currentUser = $currentUser ?? null;
$title = $title ?? 'InstaApp';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<?php if ($currentUser): ?>
<nav class="app-navbar">
    <div class="container-fluid px-3 px-lg-4">
        <div class="d-flex align-items-center justify-content-between py-2">
            <a href="/" class="navbar-brand d-flex align-items-center">
                <i class="bi bi-camera-fill fs-4"></i>
                <span class="d-none d-sm-inline">InstaApp</span>
            </a>
            <div class="app-search-form mx-2 mx-md-3">
                <i class="bi bi-search"></i>
                <input type="search" class="form-control" placeholder="Cari...">
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="/profile/<?= htmlspecialchars($currentUser['username']) ?>" class="nav-avatar" title="Profil">
                    <?php if (!empty($currentUser['profile_pic'])): ?>
                        <img src="/uploads/<?= htmlspecialchars($currentUser['profile_pic']) ?>" alt="Profil">
                    <?php else: ?>
                        <?= strtoupper(substr($currentUser['username'], 0, 1)) ?>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </div>
</nav>
<?php endif; ?>
