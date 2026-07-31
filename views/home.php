<?php
$currentUser = $currentUser ?? null;
$posts = $posts ?? [];
$comments = $comments ?? [];
$likedIds = $likedIds ?? [];
$users = $users ?? [];
$errors = $errors ?? [];
$success = $success ?? '';

require __DIR__ . '/partials/header.php';
?>

<main class="app-layout">
    <?php if ($errors || $success): ?>
    <div class="row mb-3">
        <div class="col-lg-6 mx-auto">
            <?php if ($errors): ?>
                <div class="alert alert-danger py-2 px-3 small"><?= implode('<br>', $errors) ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success py-2 px-3 small"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-3 d-none d-lg-block">
            <?php require __DIR__ . '/partials/sidebar.php'; ?>
        </div>

        <div class="col-lg-6">
            <div class="app-feed">
                <div class="card mb-3">
                    <div class="card-body d-flex align-items-center gap-2 py-3">
                        <a href="/profile/<?= htmlspecialchars($currentUser['username']) ?>" class="avatar-rounded" style="width:32px;height:32px;font-size:0.75rem">
                            <?php if (!empty($currentUser['profile_pic'])): ?>
                                <img src="/uploads/<?= htmlspecialchars($currentUser['profile_pic']) ?>" alt="">
                            <?php else: ?>
                                <?= strtoupper(substr($currentUser['username'], 0, 1)) ?>
                            <?php endif; ?>
                        </a>
                        <a href="#" class="flex-grow-1 text-decoration-none text-muted small py-2 px-3 rounded bg-light" data-bs-toggle="modal" data-bs-target="#createPostModal">
                            Ada cerita hari ini, <?= htmlspecialchars($currentUser['name'] ?: $currentUser['username']) ?>?
                        </a>
                    </div>
                </div>

                <?php if (empty($posts)): ?>
                <div class="empty-state">
                    <i class="bi bi-camera"></i>
                    <h5 class="text-dark">Belum ada postingan</h5>
                    <p class="small">Jadilah yang pertama berbagi cerita!</p>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createPostModal">Buat Postingan</button>
                </div>
                <?php endif; ?>

                <?php foreach ($posts as $post): ?>
                <div class="card mb-3">
                    <div class="card-header bg-white">
                        <div class="d-flex align-items-center gap-2">
                            <a href="/profile/<?= htmlspecialchars($post['author']) ?>" class="avatar-rounded" style="width:32px;height:32px;font-size:0.75rem">
                                <?php if (!empty($post['author_pic'])): ?>
                                    <img src="/uploads/<?= htmlspecialchars($post['author_pic']) ?>" alt="">
                                <?php else: ?>
                                    <?= strtoupper(substr($post['author'], 0, 1)) ?>
                                <?php endif; ?>
                            </a>
                            <div>
                                <a href="/profile/<?= htmlspecialchars($post['author']) ?>" class="post-user"><?= htmlspecialchars($post['author_name'] ?: $post['author']) ?></a>
                                <div class="post-time"><?= date('d M Y H:i', strtotime($post['created_at'])) ?></div>
                            </div>
                            <?php if ($post['user_id'] == $currentUser['id']): ?>
                            <form method="post" action="/delete-post" class="ms-auto m-0" onsubmit="return confirm('Hapus post ini?')">
                                <input type="hidden" name="post_id" value="<?= htmlspecialchars($post['id']) ?>">
                                <button type="submit" class="post-delete-btn" title="Hapus post">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if ($post['text']): ?>
                    <div class="post-caption"><?= htmlspecialchars($post['text']) ?></div>
                    <?php endif; ?>

                    <?php if ($post['image']): ?>
                    <a href="/post/<?= htmlspecialchars($post['id']) ?>">
                        <img src="/uploads/<?= htmlspecialchars($post['image']) ?>" class="w-100" alt="Post image" style="max-height:560px;object-fit:cover">
                    </a>
                    <?php endif; ?>

                    <div class="post-stats">
                        <span class="me-3"><i class="bi bi-heart<?= in_array($post['id'], $likedIds) ? '-fill text-danger' : '' ?>"></i> <?= $post['likes_count'] ?> suka</span>
                        <span><i class="bi bi-chat"></i> <?= $post['comments_count'] ?> komentar</span>
                    </div>

                    <div class="post-actions-bar">
                        <form method="post" action="/like" class="flex-fill m-0">
                            <input type="hidden" name="post_id" value="<?= htmlspecialchars($post['id']) ?>">
                            <button type="submit" class="post-action-btn w-100 <?= in_array($post['id'], $likedIds) ? 'liked' : '' ?>">
                                <i class="bi <?= in_array($post['id'], $likedIds) ? 'bi-heart-fill' : 'bi-heart' ?>"></i> Suka
                            </button>
                        </form>
                        <a href="/post/<?= htmlspecialchars($post['id']) ?>" class="post-action-btn">
                            <i class="bi bi-chat"></i> Komentar
                        </a>
                        <button class="post-action-btn">
                            <i class="bi bi-share"></i> Bagikan
                        </button>
                    </div>

                    <?php if (!empty($comments[$post['id']])): ?>
                    <div class="comments-section">
                        <?php foreach ($comments[$post['id']] as $comment): ?>
                        <div class="comment-item">
                            <a href="/profile/<?= htmlspecialchars($comment['username']) ?>" class="comment-user"><?= htmlspecialchars($comment['username']) ?></a>
                            <span class="comment-text"><?= htmlspecialchars($comment['text']) ?></span>
                            <?php if ($comment['user_id'] == $currentUser['id']): ?>
                            <form method="post" action="/delete-comment" class="ms-auto m-0" onsubmit="return confirm('Hapus komentar ini?')">
                                <input type="hidden" name="comment_id" value="<?= (int) $comment['id'] ?>">
                                <button type="submit" class="post-delete-btn" title="Hapus komentar">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </form>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <form method="post" action="/comment" class="comment-form">
                        <input type="hidden" name="post_id" value="<?= htmlspecialchars($post['id']) ?>">
                        <input type="text" name="comment" placeholder="Tulis komentar..." required>
                        <button type="submit" class="btn btn-sm btn-link text-decoration-none p-0 fw-semibold text-primary">Kirim</button>
                    </form>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="col-lg-3 d-none d-lg-block">
            <?php require __DIR__ . '/partials/right-panel.php'; ?>
        </div>
    </div>
</main>

<?php require __DIR__ . '/partials/create-modal.php'; ?>
<?php require __DIR__ . '/partials/bottom-nav.php'; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
