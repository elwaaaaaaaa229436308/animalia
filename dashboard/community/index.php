<?php
/**
 * HerdLink - Community
 */

require_once __DIR__ . '/../../config/config.php';

$pageTitle = 'Community - ' . SITE_NAME;
$pageHeading = 'Community';
$currentPage = 'community';

require_once __DIR__ . '/../../includes/dashboard_header.php';

$userId = getCurrentUserId();

// Build posts query defensively in case `visibility` column is not present
$params = [$userId];
$whereClause = '';
if (function_exists('columnExists') && columnExists('community_posts', 'visibility')) {
    $whereClause = "WHERE (cp.visibility IS NULL OR cp.visibility = 'public' OR cp.author_id = ? )";
    // second param for the WHERE author_id = ?
    $params[] = $userId;
}

$sql = "SELECT cp.*, u.full_name as author_name, u.avatar_url as author_avatar,
            (SELECT COUNT(*) FROM post_likes WHERE post_id = cp.id AND user_id = ?) as user_liked
     FROM community_posts cp
     JOIN users u ON cp.author_id = u.id
     {$whereClause}
     ORDER BY cp.is_pinned DESC, cp.created_at DESC
     LIMIT 20";

$posts = fetchAll($sql, $params);
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Community</h1>
        <p class="page-description">Connect with other farmers and pet owners</p>
    </div>
    <div class="page-actions">
        <a href="<?= url('dashboard/community/post.php') ?>" class="btn btn-primary">
            + Create Post
        </a>
    </div>
</div>

<div class="grid" style="grid-template-columns: 2fr 1fr;">
    <!-- Posts Feed -->
    <div>
        <?php if (!empty($posts)): ?>
            <?php foreach ($posts as $post): ?>
                <div class="card mb-4">
                    <div class="card-body">
                        <!-- Author Info -->
                        <div class="flex gap-3 mb-3">
                                <a href="<?= profileUrl($post['author_id']) ?>" class="user-avatar">
                                    <?php if (!empty($post['author_avatar'])): ?>
                                        <img src="<?= e($post['author_avatar']) ?>" alt="Avatar" style="width:100%; height:100%; object-fit:cover; border-radius:50%; display:block;">
                                    <?php else: ?>
                                        <?= strtoupper(substr($post['author_name'] ?? 'U', 0, 1)) ?>
                                    <?php endif; ?>
                                </a>
                            <div>
                                <div style="font-weight: 600;"><?= e($post['author_name']) ?></div>
                                <div class="text-sm text-muted"><?= timeAgo($post['created_at']) ?></div>
                            </div>
                            <?php if ($post['is_pinned']): ?>
                                <span class="badge badge-primary" style="margin-left: auto;">Pinned</span>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Content -->
                        <p style="margin-bottom: 1rem; line-height: 1.6;"><?= nl2br(e($post['content'])) ?></p>
                        
                        <!-- Images -->
                        <?php 
                            $images = json_decode($post['images'] ?? '[]', true);
                            if (!empty($images)): 
                        ?>
                            <div style="display: flex; gap: 0.5rem; margin-bottom: 1rem; overflow-x: auto;">
                                <?php foreach ($images as $img): ?>
                                    <img src="<?= e($img) ?>" alt="" style="max-height: 200px; border-radius: var(--radius);">
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Tags -->
                        <?php 
                            $tags = json_decode($post['tags'] ?? '[]', true);
                            if (!empty($tags)): 
                        ?>
                            <div style="display: flex; gap: 0.5rem; margin-bottom: 1rem;">
                                <?php foreach ($tags as $tag): ?>
                                    <span class="badge badge-secondary">#<?= e($tag) ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Actions -->
                        <div class="flex gap-4" style="border-top: 1px solid var(--color-border); padding-top: 1rem;">
                            <form method="POST" action="<?= url('dashboard/community/like.php') ?>" style="margin: 0;">
                                <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                                <button type="submit" class="btn btn-ghost btn-sm <?= $post['user_liked'] ? 'active' : '' ?>">
                                    <?= $post['user_liked'] ? '&#x2764;' : '&#x2661;' ?> 
                                    <?= $post['likes_count'] ?> likes
                                </button>
                            </form>
                            <a href="<?= url('dashboard/community/view.php?id=' . $post['id']) ?>" class="btn btn-ghost btn-sm">
                                &#x1F4AC; <?= $post['comments_count'] ?> comments
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="card">
                <div class="card-body">
                    <div class="empty-state">
                        <div class="empty-state-icon">&#x1F465;</div>
                        <h3>No posts yet</h3>
                        <p>Be the first to share something with the community!</p>
                        <a href="<?= url('dashboard/community/post.php') ?>" class="btn btn-primary">
                            + Create post
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Sidebar -->
    <div>
        <!-- Create Post Card -->
        <div class="card mb-4">
            <div class="card-body">
                <h4 class="mb-3">Share Something</h4>
                <a href="<?= url('dashboard/community/post.php') ?>" class="btn btn-primary" style="width: 100%;">
                    + Create Post
                </a>
            </div>
        </div>
        
        <!-- Community Stats -->
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Community Stats</h4>
            </div>
            <div class="card-body">
                <div class="list-item" style="padding: 0.5rem 0;">
                    <span class="text-muted">Total Members</span>
                    <span style="font-weight: 600;">
                        <?= fetchValue("SELECT COUNT(*) FROM users") ?>
                    </span>
                </div>
                <div class="list-item" style="padding: 0.5rem 0;">
                    <span class="text-muted">Total Posts</span>
                    <span style="font-weight: 600;">
                        <?= fetchValue("SELECT COUNT(*) FROM community_posts") ?>
                    </span>
                </div>
                <div class="list-item" style="padding: 0.5rem 0;">
                    <span class="text-muted">Animals Registered</span>
                    <span style="font-weight: 600;">
                        <?= fetchValue("SELECT COUNT(*) FROM animals") ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/dashboard_footer.php'; ?>
