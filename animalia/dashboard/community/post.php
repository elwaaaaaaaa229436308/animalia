<?php
/**
 * HerdLink - Create Post
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

requireLogin();

$userId = getCurrentUserId();
$error = '';

// Handle form submission BEFORE any output
if (isPost()) {
    $content = trim(post('content', ''));
    $postType = post('post_type', 'general');
    $visibility = post('visibility', 'public');
    $tags = trim(post('tags', ''));
    
    if (empty($content)) {
        $error = 'Please enter some content for your post.';
    } elseif (strlen($content) < 10) {
        $error = 'Post content must be at least 10 characters.';
    } else {
        // Process tags
        $tagsArray = [];
        if (!empty($tags)) {
            $tagsArray = array_map('trim', explode(',', $tags));
            $tagsArray = array_filter($tagsArray);
            $tagsArray = array_slice($tagsArray, 0, 5); // Max 5 tags
        }
        
        // Build insert data; include visibility only if column exists
        $data = [
            'author_id' => $userId,
            'content' => $content,
            'post_type' => $postType,
            'tags' => json_encode($tagsArray),
            'created_at' => date('Y-m-d H:i:s')
        ];

        if (columnExists('community_posts', 'visibility')) {
            $data['visibility'] = in_array($visibility, ['public', 'private', 'friends'], true) ? $visibility : 'public';
        }

        $postId = insert('community_posts', $data);
        
        if ($postId) {
            flash('success', 'Post created successfully!');
            redirect(url('dashboard/community'));
        } else {
            $error = 'Failed to create post. Please try again.';
        }
    }
}

// Now include the header after all redirects are done
$pageTitle = 'Create Post - ' . SITE_NAME;
$pageHeading = 'Create Post';
$currentPage = 'community';
require_once __DIR__ . '/../../includes/dashboard_header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Create Post</h1>
        <p class="page-description">Share something with the community</p>
    </div>
    <div class="page-actions">
        <a href="<?= url('dashboard/community') ?>" class="btn btn-outline">
            Back to Community
        </a>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form method="POST">
            <div class="form-group">
                <label class="form-label" for="post_type">Post Type</label>
                <select id="post_type" name="post_type" class="form-select">
                    <option value="general" <?= post('post_type') === 'general' ? 'selected' : '' ?>>General</option>
                    <option value="question" <?= post('post_type') === 'question' ? 'selected' : '' ?>>Question</option>
                    <option value="tip" <?= post('post_type') === 'tip' ? 'selected' : '' ?>>Tip / Advice</option>
                    <option value="story" <?= post('post_type') === 'story' ? 'selected' : '' ?>>Story</option>
                    <option value="showcase" <?= post('post_type') === 'showcase' ? 'selected' : '' ?>>Showcase</option>
                    <option value="alert" <?= post('post_type') === 'alert' ? 'selected' : '' ?>>Alert / Warning</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="visibility">Visibility</label>
                <select id="visibility" name="visibility" class="form-select">
                    <option value="public" <?= post('visibility') === 'public' ? 'selected' : '' ?>>Public</option>
                    <option value="private" <?= post('visibility') === 'private' ? 'selected' : '' ?>>Private (only you)</option>
                    <option value="friends" <?= post('visibility') === 'friends' ? 'selected' : '' ?>>Friends Only</option>
                </select>
                <span class="form-hint">Choose who can see this post</span>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="content">Content *</label>
                <textarea 
                    id="content" 
                    name="content" 
                    class="form-textarea"
                    rows="8"
                    placeholder="What's on your mind? Share updates, ask questions, or give advice to fellow farmers and pet owners..."
                    required
                ><?= e(post('content', '')) ?></textarea>
                <span class="form-hint">Minimum 10 characters</span>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="tags">Tags</label>
                <input 
                    type="text" 
                    id="tags" 
                    name="tags" 
                    class="form-input"
                    placeholder="cattle, health, tips (comma separated)"
                    value="<?= e(post('tags', '')) ?>"
                >
                <span class="form-hint">Add up to 5 tags, separated by commas</span>
            </div>
            
            <div class="flex gap-3">
                <button type="submit" class="btn btn-primary">
                    Publish Post
                </button>
                <a href="<?= url('dashboard/community') ?>" class="btn btn-outline">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/dashboard_footer.php'; ?>
