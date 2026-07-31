<?php $currentUser = $currentUser ?? null; ?>
<?php if ($currentUser): ?>
<nav class="bottom-nav d-lg-none">
    <a href="/" class="bottom-nav-link <?= ($_SERVER['REQUEST_URI'] ?? '/') === '/' ? 'active' : '' ?>">
        <i class="bi bi-house-door<?= ($_SERVER['REQUEST_URI'] ?? '/') === '/' ? '-fill' : '' ?>"></i>
        <span>Beranda</span>
    </a>
    <a href="#" class="bottom-nav-link">
        <i class="bi bi-compass"></i>
        <span>Jelajahi</span>
    </a>
    <a href="#" class="bottom-nav-create" data-bs-toggle="modal" data-bs-target="#createPostModal">
        <i class="bi bi-plus-lg"></i>
    </a>
    <a href="#" class="bottom-nav-link">
        <i class="bi bi-bell"></i>
        <span>Notifikasi</span>
    </a>
    <a href="/profile/<?= htmlspecialchars($currentUser['username']) ?>" class="bottom-nav-link <?= strpos($_SERVER['REQUEST_URI'] ?? '', '/profile/') === 0 ? 'active' : '' ?>">
        <i class="bi bi-person<?= strpos($_SERVER['REQUEST_URI'] ?? '', '/profile/') === 0 ? '-fill' : '' ?>"></i>
        <span>Profil</span>
    </a>
</nav>
<?php endif; ?>
