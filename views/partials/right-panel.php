<?php
$currentUser = $currentUser ?? null;
$users = $users ?? [];
?>
<?php if ($currentUser): ?>
<aside class="app-right">
    <div class="card mb-3">
        <div class="card-body py-3">
            <div class="mini-profile">
                <a href="/profile/<?= htmlspecialchars($currentUser['username']) ?>" class="avatar-rounded" style="width:40px;height:40px;font-size:0.875rem">
                    <?php if (!empty($currentUser['profile_pic'])): ?>
                        <img src="/uploads/<?= htmlspecialchars($currentUser['profile_pic']) ?>" alt="">
                    <?php else: ?>
                        <?= strtoupper(substr($currentUser['username'], 0, 1)) ?>
                    <?php endif; ?>
                </a>
                <div class="mini-profile-info">
                    <a href="/profile/<?= htmlspecialchars($currentUser['username']) ?>" class="mini-profile-name"><?= htmlspecialchars($currentUser['name'] ?: $currentUser['username']) ?></a>
                    <div class="mini-profile-username">@<?= htmlspecialchars($currentUser['username']) ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body py-3">
            <div class="suggest-header">Saran untuk kamu</div>
            <?php $count = 0; ?>
            <?php foreach ($users as $suggestedUser): ?>
                <?php if ($suggestedUser['id'] === $currentUser['id']) continue; ?>
                <?php if (++$count > 5) break; ?>
                <div class="suggest-item">
                    <a href="/profile/<?= htmlspecialchars($suggestedUser['username']) ?>" class="avatar-rounded" style="width:28px;height:28px;font-size:0.65rem">
                        <?php if (!empty($suggestedUser['profile_pic'])): ?>
                            <img src="/uploads/<?= htmlspecialchars($suggestedUser['profile_pic']) ?>" alt="">
                        <?php else: ?>
                            <?= strtoupper(substr($suggestedUser['username'], 0, 1)) ?>
                        <?php endif; ?>
                    </a>
                    <div>
                        <a href="/profile/<?= htmlspecialchars($suggestedUser['username']) ?>" class="suggest-name"><?= htmlspecialchars($suggestedUser['name'] ?: $suggestedUser['username']) ?></a>
                        <div class="suggest-username">@<?= htmlspecialchars($suggestedUser['username']) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</aside>
<?php endif; ?>
