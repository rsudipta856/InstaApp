<?php
$currentUser = $currentUser ?? null;
$post = $post ?? [];
$comments = $comments ?? [];
$liked = $liked ?? false;
$errors = $_SESSION['errors'] ?? [];
$success = $_SESSION['success'] ?? '';
unset($_SESSION['errors'], $_SESSION['success']);

require __DIR__ . '/partials/header.php';
?>

<main class="app-layout">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="/" class="btn btn-light btn-sm mb-3">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>

            <?php if ($errors): ?>
                <div class="alert alert-danger py-2 px-3 small"><?= implode('<br>', $errors) ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success py-2 px-3 small"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <div class="detail-card">
                <div class="row g-0">
                    <div class="col-md-7">
                        <?php if ($post['image']): ?>
                            <img src="/uploads/<?= htmlspecialchars($post['image']) ?>" alt="Post image">
                        <?php else: ?>
                            <div class="d-flex align-items-center justify-content-center bg-dark" style="min-height:300px">
                                <i class="bi bi-image text-secondary fs-1"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-5 d-flex flex-column">
                        <div class="p-3 border-bottom d-flex align-items-center gap-2">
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

                        <div class="p-3 flex-grow-1 overflow-auto" style="max-height:300px">
                            <?php if ($post['text']): ?>
                            <div class="detail-caption">
                                <strong><?= htmlspecialchars($post['author_name'] ?: $post['author']) ?></strong>
                                <span><?= htmlspecialchars($post['text']) ?></span>
                            </div>
                            <?php endif; ?>

                            <div class="mt-3">
                                <?php if ($comments): ?>
                                    <?php foreach ($comments as $comment): ?>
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
                                <?php else: ?>
                                    <p class="text-muted small">Belum ada komentar.</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="detail-stats">
                            <form method="post" action="/like" class="m-0 d-inline">
                                <input type="hidden" name="post_id" value="<?= htmlspecialchars($post['id']) ?>">
                                <button type="submit" class="btn btn-sm btn-link text-decoration-none p-0 <?= $liked ? 'text-danger' : 'text-dark' ?>">
                                    <i class="bi <?= $liked ? 'bi-heart-fill' : 'bi-heart' ?>"></i> <?= $post['likes_count'] ?> suka
                                </button>
                            </form>
                            <span><i class="bi bi-chat"></i> <?= $post['comments_count'] ?> komentar</span>
                        </div>

                        <form method="post" action="/comment" class="comment-form border-top">
                            <input type="hidden" name="post_id" value="<?= htmlspecialchars($post['id']) ?>">
                            <input type="text" name="comment" placeholder="Tulis komentar..." required>
                            <button type="submit" class="btn btn-sm btn-link text-decoration-none p-0 fw-semibold text-primary">Kirim</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
