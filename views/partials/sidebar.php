<?php $currentUser = $currentUser ?? null; ?>
<?php if ($currentUser): ?>
<aside class="app-sidebar">
    <div class="sidebar-card">
        <a href="/" class="sidebar-link <?= ($_SERVER['REQUEST_URI'] ?? '/') === '/' ? 'active' : '' ?>">
            <i class="bi bi-house-door"></i> Beranda
        </a>
        <a href="#" class="sidebar-link">
            <i class="bi bi-compass"></i> Jelajahi
        </a>
        <a href="#" class="sidebar-link" data-bs-toggle="modal" data-bs-target="#createPostModal">
            <i class="bi bi-plus-square"></i> Buat Post
        </a>
        <a href="#" class="sidebar-link">
            <i class="bi bi-bell"></i> Notifikasi
        </a>
        <a href="/profile/<?= htmlspecialchars($currentUser['username']) ?>" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'] ?? '', '/profile/') === 0 ? 'active' : '' ?>">
            <i class="bi bi-person"></i> Profil
        </a>
        <hr class="sidebar-divider">
        <a href="/logout" class="sidebar-link text-danger">
            <i class="bi bi-box-arrow-right"></i> Keluar
        </a>
    </div>
</aside>
<?php endif; ?>
