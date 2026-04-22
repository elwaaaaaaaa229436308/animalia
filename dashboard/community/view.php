<?php
/**
 * HerdLink - View Post
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

requireLogin();

$postId = (int) get('id', 0);
$userId = getCurrentUserId();

if (!$postId) {
    redirect(url('dashboard/community'));
}

// Get post
$post = fetchOne(
    "SELECT cp.*, u.full_name as author_name, u.avatar_url as author_avatar, u.id as author_id,
            (SELECT COUNT(*) FROM post_likes WHERE post_id = cp.id AND user_id = ?) as user_liked
     FROM community_posts cp
     JOIN users u ON cp.author_id = u.id
     WHERE cp.id = ?",
    [$userId, $postId]
);

if (!$post) {
    flash('error', 'Post not found.');
    redirect(url('dashboard/community'));
}

// Enforce visibility: private posts only visible to author
if (isset($post['visibility']) && $post['visibility'] === 'private' && $post['author_id'] !== $userId) {
    flash('error', 'This post is private.');
    redirect(url('dashboard/community'));
}

$pageTitle = truncate($post['content'], 50) . ' - ' . SITE_NAME;
$pageHeading = 'Post';
$currentPage = 'community';

// Handle comment submission
$error = '';
if (isPost()) {
    $comment = trim(post('comment', ''));
    
    if (empty($comment)) {
        $error = 'Please enter a comment.';
    } else {
        $imageUrl = '';
        $videoUrl = '';
        
        // Handle image upload if provided
        if (!empty($_FILES['comment_image']['name'])) {
            $result = uploadFile($_FILES['comment_image'], 'comments');
            if ($result['success']) {
                $imageUrl = $result['url'];
            } else {
                $error = $result['error'];
            }
        }
        
        // Handle video upload if provided
        if (!empty($_FILES['comment_video']['name'])) {
            $result = uploadFile($_FILES['comment_video'], 'comments');
            if ($result['success']) {
                $videoUrl = $result['url'];
            } else {
                $error = $result['error'];
            }
        }
        
        if (!$error) {
            // Build insert data only for columns that exist in the table
            $data = [
                'post_id' => $postId,
                'author_id' => $userId,
                'content' => $comment,
                'created_at' => date('Y-m-d H:i:s')
            ];

            if (!empty($imageUrl) && columnExists('post_comments', 'image_url')) {
                $data['image_url'] = $imageUrl;
            }

            if (!empty($videoUrl) && columnExists('post_comments', 'video_url')) {
                $data['video_url'] = $videoUrl;
            }

            // If image/video fields are supported but empty, set NULL explicitly
            if (columnExists('post_comments', 'image_url') && empty($data['image_url'])) {
                $data['image_url'] = null;
            }
            if (columnExists('post_comments', 'video_url') && empty($data['video_url'])) {
                $data['video_url'] = null;
            }

            $commentId = insert('post_comments', $data);
            
            if ($commentId) {
                // Update comment count
                query("UPDATE community_posts SET comments_count = comments_count + 1 WHERE id = ?", [$postId]);
                redirect(url('dashboard/community/view.php?id=' . $postId));
            } else {
                $error = 'Failed to add comment.';
            }
        }
    }
}

// Get comments
$comments = fetchAll(
    "SELECT pc.*, u.full_name as author_name, u.avatar_url as author_avatar
     FROM post_comments pc
     JOIN users u ON pc.author_id = u.id
     WHERE pc.post_id = ?
     ORDER BY pc.created_at ASC",
    [$postId]
);

require_once __DIR__ . '/../../includes/dashboard_header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Post</h1>
        <p class="page-description">View and comment on this post</p>
    </div>
    <div class="page-actions">
        <a href="<?= url('dashboard/community') ?>" class="btn btn-outline">
            Back to Community
        </a>
    </div>
</div>

<!-- Post -->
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
                <a href="<?= profileUrl($post['author_id']) ?>" style="font-weight: 600; color: inherit; text-decoration: none;">
                    <?= e($post['author_name']) ?>
                </a>
                <div class="text-sm text-muted"><?= timeAgo($post['created_at']) ?></div>
            </div>
            <?php if ($post['post_type'] !== 'general'): ?>
                <span class="badge badge-secondary" style="margin-left: auto;"><?= ucfirst($post['post_type']) ?></span>
            <?php endif; ?>
        </div>
        
        <!-- Content -->
        <p style="margin-bottom: 1rem; line-height: 1.6; white-space: pre-wrap;"><?= e($post['content']) ?></p>
        
        <!-- Tags -->
        <?php 
            $tags = json_decode($post['tags'] ?? '[]', true);
            if (!empty($tags)): 
        ?>
            <div style="display: flex; gap: 0.5rem; margin-bottom: 1rem; flex-wrap: wrap;">
                <?php foreach ($tags as $tag): ?>
                    <span class="badge badge-secondary">#<?= e($tag) ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <!-- Actions -->
        <div class="flex gap-4" style="border-top: 1px solid var(--color-border); padding-top: 1rem;">
            <form method="POST" action="<?= url('dashboard/community/like.php') ?>" style="margin: 0;">
                <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                <input type="hidden" name="redirect" value="<?= url('dashboard/community/view.php?id=' . $post['id']) ?>">
                <button type="submit" class="btn btn-ghost btn-sm <?= $post['user_liked'] ? 'active' : '' ?>">
                    <?= $post['user_liked'] ? '&#x2764;' : '&#x2661;' ?> 
                    <?= $post['likes_count'] ?> likes
                </button>
            </form>
            <span class="btn btn-ghost btn-sm" style="cursor: default;">
                <?= count($comments) ?> comments
            </span>
        </div>
    </div>
</div>

<!-- Comments Section -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Comments (<?= count($comments) ?>)</h3>
    </div>
    <div class="card-body">
        <?php if ($error): ?>
            <div class="alert alert-danger mb-4"><?= e($error) ?></div>
        <?php endif; ?>
        
        <!-- Add Comment Form -->
        <form method="POST" enctype="multipart/form-data" class="mb-4">
            <div class="form-group">
                <textarea 
                    name="comment" 
                    class="form-textarea"
                    rows="3"
                    placeholder="Write a comment..."
                    required
                ></textarea>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label" for="comment_image">📷 Add Image (Optional)</label>
                    <input 
                        type="file" 
                        id="comment_image" 
                        name="comment_image" 
                        class="form-input"
                        accept="image/*"
                    >
                    <span class="form-hint">JPG, PNG or GIF. Max 5MB.</span>
                </div>
                <div class="form-group">
                    <label class="form-label" for="comment_video">🎥 Add Video (Optional)</label>
                    <input 
                        type="file" 
                        id="comment_video" 
                        name="comment_video" 
                        class="form-input"
                        accept="video/*"
                    >
                    <span class="form-hint">MP4, WebM or MOV. Max 100MB.</span>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-sm">
                Post Comment
            </button>
        </form>
        
        <!-- Comments List -->
        <?php if (!empty($comments)): ?>
            <div style="border-top: 1px solid var(--color-border); padding-top: 1rem;">
                <?php foreach ($comments as $comment): ?>
                    <div class="flex gap-3 mb-4">
                        <a href="<?= profileUrl($comment['author_id']) ?>" class="user-avatar" style="width: 36px; height: 36px; font-size: 0.875rem;">
                            <?php if (!empty($comment['author_avatar'])): ?>
                                <img src="<?= e($comment['author_avatar']) ?>" alt="Avatar" style="width:100%; height:100%; object-fit:cover; border-radius:50%; display:block;">
                            <?php else: ?>
                                <?= strtoupper(substr($comment['author_name'] ?? 'U', 0, 1)) ?>
                            <?php endif; ?>
                        </a>
                        <div style="flex: 1;">
                            <div class="flex gap-2" style="align-items: baseline;">
                                <a href="<?= profileUrl($comment['author_id']) ?>" style="font-weight: 600; color: inherit; text-decoration: none;">
                                    <?= e($comment['author_name']) ?>
                                </a>
                                <span class="text-sm text-muted"><?= timeAgo($comment['created_at']) ?></span>
                            </div>
                            <p style="margin: 0.25rem 0 0.5rem; line-height: 1.5;"><?= nl2br(e($comment['content'])) ?></p>
                            <?php if (!empty($comment['image_url'])): ?>
                                <div class="media-container">
                                    <img src="<?= e($comment['image_url']) ?>" alt="Comment image" class="media-image">
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($comment['video_url'])): ?>
                                <div class="media-container">
                                    <video controls class="media-video">
                                        <source src="<?= e($comment['video_url']) ?>" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-muted text-center" style="padding: 2rem 0;">No comments yet. Be the first to comment!</p>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/dashboard_footer.php'; ?>
