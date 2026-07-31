<?php
$currentUser = $currentUser ?? null;
$profileUser = $profileUser ?? [];
$posts = $posts ?? [];
$postsCount = $postsCount ?? 0;
$followersCount = $followersCount ?? 0;
$followingCount = $followingCount ?? 0;
$isOwnProfile = $currentUser && $currentUser['id'] === $profileUser['id'];
$errors = $_SESSION['errors'] ?? [];
$success = $_SESSION['success'] ?? '';
unset($_SESSION['errors'], $_SESSION['success']);

require __DIR__ . '/partials/header.php';
?>

<main class="app-layout">
    <div class="row">
        <div class="col-lg-3 d-none d-lg-block">
            <?php require __DIR__ . '/partials/sidebar.php'; ?>
        </div>

        <div class="col-lg-9">
            <?php if ($errors): ?>
                <div class="alert alert-danger py-2 px-3 small mb-3"><?= implode('<br>', $errors) ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success py-2 px-3 small mb-3"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <div class="profile-header">
                <div class="profile-header-top">
                    <div class="avatar-rounded" style="width:80px;height:80px;font-size:1.75rem">
                        <?php if (!empty($profileUser['profile_pic'])): ?>
                            <img src="/uploads/<?= htmlspecialchars($profileUser['profile_pic']) ?>" alt="">
                        <?php else: ?>
                            <?= strtoupper(substr($profileUser['username'], 0, 1)) ?>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h1 class="profile-display-name"><?= htmlspecialchars($profileUser['name'] ?: $profileUser['username']) ?></h1>
                        <div class="profile-display-username">@<?= htmlspecialchars($profileUser['username']) ?></div>
                        <?php if (!empty($profileUser['bio'])): ?>
                            <p class="profile-bio-text"><?= htmlspecialchars($profileUser['bio']) ?></p>
                        <?php endif; ?>
                        <?php if ($isOwnProfile): ?>
                            <a href="/edit-profile" class="btn btn-outline-primary btn-sm">Edit Profil</a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="profile-stats-row">
                    <div class="profile-stat">
                        <strong><?= $postsCount ?></strong>
                        <span>Postingan</span>
                    </div>
                    <div class="profile-stat">
                        <strong><?= $followersCount ?></strong>
                        <span>Pengikut</span>
                    </div>
                    <div class="profile-stat">
                        <strong><?= $followingCount ?></strong>
                        <span>Mengikuti</span>
                    </div>
                </div>
            </div>

            <?php if ($posts): ?>
            <div class="profile-gallery">
                <?php foreach ($posts as $post): ?>
                <a href="/post/<?= htmlspecialchars($post['id']) ?>" class="gallery-item">
                    <?php if ($post['image']): ?>
                        <img src="/uploads/<?= htmlspecialchars($post['image']) ?>" alt="Post">
                    <?php else: ?>
                        <div class="gallery-text-item">
                            <i class="bi bi-file-text"></i>
                            <span><?= htmlspecialchars(mb_substr($post['text'], 0, 40)) ?></span>
                        </div>
                    <?php endif; ?>
                </a>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-camera"></i>
                <h5 class="text-dark">Belum ada postingan</h5>
                <p class="small">Belum ada postingan untuk ditampilkan.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php require __DIR__ . '/partials/create-modal.php'; ?>
<?php require __DIR__ . '/partials/bottom-nav.php'; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
