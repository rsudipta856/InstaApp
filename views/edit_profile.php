<?php
$currentUser = $currentUser ?? null;
$errors = $errors ?? [];
$success = $success ?? '';

require __DIR__ . '/partials/header.php';
?>

<main class="app-layout">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Edit Profil</h5>

                    <?php if ($errors): ?>
                        <div class="alert alert-danger py-2 px-3 small"><?= implode('<br>', $errors) ?></div>
                    <?php endif; ?>
                    <?php if ($success): ?>
                        <div class="alert alert-success py-2 px-3 small"><?= htmlspecialchars($success) ?></div>
                    <?php endif; ?>

                    <form method="post" action="/update-profile" enctype="multipart/form-data">
                        <div class="edit-avatar-wrap">
                            <div class="edit-avatar-btn">
                                <?php if (!empty($currentUser['profile_pic'])): ?>
                                    <img src="/uploads/<?= htmlspecialchars($currentUser['profile_pic']) ?>" alt="" class="avatar-rounded" style="width:80px;height:80px;font-size:1.75rem" id="editAvatarImg">
                                <?php else: ?>
                                    <div class="avatar-rounded" style="width:80px;height:80px;font-size:1.75rem" id="editAvatarInitial"><?= strtoupper(substr($currentUser['username'], 0, 1)) ?></div>
                                <?php endif; ?>
                                <div class="overlay" id="editAvatarOverlay">
                                    <i class="bi bi-camera-fill"></i>
                                </div>
                                <input type="file" name="profile_pic" accept="image/*" id="editAvatarInput" hidden>
                            </div>
                            <div>
                                <strong><?= htmlspecialchars($currentUser['name'] ?: $currentUser['username']) ?></strong>
                                <div class="text-muted small">@<?= htmlspecialchars($currentUser['username']) ?></div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($currentUser['name'] ?? '') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" value="<?= htmlspecialchars($currentUser['username']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Bio</label>
                            <textarea class="form-control" name="bio" rows="4" placeholder="Ceritakan tentang dirimu..."><?= htmlspecialchars($currentUser['bio'] ?? '') ?></textarea>
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="/profile/<?= htmlspecialchars($currentUser['username']) ?>" class="btn btn-light btn-sm">Batal</a>
                            <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require __DIR__ . '/partials/bottom-nav.php'; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
