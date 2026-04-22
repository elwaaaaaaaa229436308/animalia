<?php
/**
 * HerdLink - Group View
 */

require_once __DIR__ . '/../../config/config.php';

$pageTitle = 'Group - ' . SITE_NAME;
$currentPage = 'groups';

require_once __DIR__ . '/../../includes/dashboard_header.php';

$userId = getCurrentUserId();
$groupId = (int) get('id', 0);

if (!$groupId) {
    redirect(url('dashboard/groups'));
}

// Get group
$group = getGroupById($groupId);
if (!$group) {
    flash('error', 'Group not found.');
    redirect(url('dashboard/groups'));
}

$pageHeading = $group['name'];
$pageTitle = $group['name'] . ' - ' . SITE_NAME;
$isMember = isGroupMember($groupId, $userId);
$userRole = getUserGroupRole($groupId, $userId);

// Check private group access
if ($group['is_private'] && !$isMember) {
    flash('error', 'This is a private group. You must be a member to view it.');
    redirect(url('dashboard/groups'));
}

// Handle join group
if (isPost() && post('action') === 'join') {
    if (!$isMember) {
        insert('group_members', [
            'group_id' => $groupId,
            'user_id' => $userId,
            'role' => 'member',
            'joined_at' => date('Y-m-d H:i:s')
        ]);
        
        query("UPDATE community_groups SET members_count = members_count + 1 WHERE id = ?", [$groupId]);
        $isMember = true;
        $userRole = 'member';
        flash('success', 'You joined the group!');
        redirect(url('dashboard/groups/view.php?id=' . $groupId));
    }
}

// Handle leave group (not owner)
if (isPost() && post('action') === 'leave' && $userRole !== 'owner') {
    delete('group_members', 'group_id = ? AND user_id = ?', [$groupId, $userId]);
    query("UPDATE community_groups SET members_count = GREATEST(members_count - 1, 0) WHERE id = ?", [$groupId]);
    flash('success', 'You left the group!');
    redirect(url('dashboard/groups'));
}

// Handle post submission
$postError = '';
if (isPost() && post('action') === 'post' && $isMember) {
    $content = trim(post('content', ''));
    if (empty($content)) {
        $postError = 'Please enter a message.';
    } else {
        $imageUrl = '';
        $videoUrl = '';
        
        // Handle image upload
        if (!empty($_FILES['group_image']['name'])) {
            $result = uploadFile($_FILES['group_image'], 'groups');
            if ($result['success']) {
                $imageUrl = $result['url'];
            } else {
                $postError = $result['error'];
            }
        }
        
        // Handle video upload
        if (!empty($_FILES['group_video']['name']) && !$postError) {
            $result = uploadFile($_FILES['group_video'], 'groups');
            if ($result['success']) {
                $videoUrl = $result['url'];
            } else {
                $postError = $result['error'];
            }
        }
        
        if (!$postError) {
            $postId = insert('group_posts', [
                'group_id' => $groupId,
                'author_id' => $userId,
                'content' => $content,
                'image_url' => $imageUrl ?: null,
                'video_url' => $videoUrl ?: null,
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            if ($postId) {
                flash('success', 'Post added!');
                redirect(url('dashboard/groups/view.php?id=' . $groupId));
            }
        }
    }
}

// Get group posts and members
$posts = getGroupPosts($groupId, 10, 0);
$members = getGroupMembers($groupId);
?>

<div class="page-header">
    <div>
        <h1 class="page-title"><?= e($group['name']) ?></h1>
        <p class="page-description"><?= e($group['description']) ?></p>
    </div>
    <div class="page-actions">
        <?php if (!$isMember): ?>
            <form method="POST" style="display: inline;">
                <input type="hidden" name="action" value="join">
                <button type="submit" class="btn btn-primary">Join Group</button>
            </form>
        <?php else: ?>
            <?php if (in_array($userRole, ['owner', 'admin', 'moderator'])): ?>
                <a href="<?= url('dashboard/groups/manage.php?id=' . $groupId) ?>" class="btn btn-outline">Manage Group</a>
            <?php endif; ?>
            <?php if ($userRole !== 'owner'): ?>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="leave">
                    <button type="submit" class="btn btn-outline" onclick="return confirm('Leave this group?')">Leave Group</button>
                </form>
            <?php endif; ?>
        <?php endif; ?>
        <a href="<?= url('dashboard/groups') ?>" class="btn btn-outline">Back to Groups</a>
    </div>
</div>

<div class="grid grid-3">
    <!-- Main Content -->
    <div style="grid-column: span 2;">
        <!-- Group Info -->
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">About</h3>
            </div>
            <div class="card-body">
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                    <div>
                        <small class="text-muted">Members</small>
                        <div style="font-size: 1.5rem; font-weight: 600;"><?= $group['member_count'] ?></div>
                    </div>
                    <div>
                        <small class="text-muted">Category</small>
                        <div style="font-size: 1.5rem; font-weight: 600;"><?= ucfirst($group['category']) ?></div>
                    </div>
                    <div>
                        <small class="text-muted">Admin</small>
                        <div style="font-weight: 600;"><?= e($group['owner_name']) ?></div>
                    </div>
                    <div>
                        <small class="text-muted">Privacy</small>
                        <div style="font-weight: 600;"><?= $group['is_private'] ? 'Private' : 'Public' ?></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Posts -->
        <?php if ($isMember): ?>
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title">Post to Group</h3>
                </div>
                <div class="card-body">
                    <?php if ($postError): ?>
                        <div class="alert alert-danger mb-3"><?= e($postError) ?></div>
                    <?php endif; ?>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="post">
                        <div class="form-group">
                            <textarea 
                                name="content" 
                                class="form-textarea"
                                placeholder="Share something with the group..."
                                rows="3"
                                required
                            ></textarea>
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                            <div class="form-group">
                                <label class="form-label" for="group_image">📷 Add Image (Optional)</label>
                                <input 
                                    type="file" 
                                    id="group_image" 
                                    name="group_image" 
                                    class="form-input"
                                    accept="image/*"
                                >
                                <span class="form-hint">Max 5MB</span>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="group_video">🎥 Add Video (Optional)</label>
                                <input 
                                    type="file" 
                                    id="group_video" 
                                    name="group_video" 
                                    class="form-input"
                                    accept="video/*"
                                >
                                <span class="form-hint">Max 100MB</span>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">Post</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Group Posts -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Discussions (<?= count($posts) ?>)</h3>
            </div>
            <div class="card-body">
                <?php if (!empty($posts)): ?>
                    <?php foreach ($posts as $post): ?>
                        <div style="padding: 1rem; border-bottom: 1px solid var(--color-border);">
                            <div class="flex gap-3 mb-2">
                                <a href="<?= profileUrl($post['author_id']) ?>" class="user-avatar" style="width: 36px; height: 36px; font-size: 0.875rem;">
                                    <?php if (!empty($post['author_avatar'])): ?>
                                        <img src="<?= e($post['author_avatar']) ?>" alt="Avatar" style="width:100%; height:100%; object-fit:cover; border-radius:50%; display:block;">
                                    <?php else: ?>
                                        <?= strtoupper(substr($post['author_name'] ?? 'U', 0, 1)) ?>
                                    <?php endif; ?>
                                </a>
                                <div>
                                    <strong><?= e($post['author_name']) ?></strong>
                                    <div class="text-sm text-muted"><?= timeAgo($post['created_at']) ?></div>
                                </div>
                            </div>
                            <p style="margin: 0.5rem 0 0; line-height: 1.5;"><?= nl2br(e($post['content'])) ?></p>
                            <?php if (!empty($post['image_url'])): ?>
                                <div class="media-container">
                                    <img src="<?= e($post['image_url']) ?>" alt="Post image" class="media-image">
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($post['video_url'])): ?>
                                <div class="media-container">
                                    <video controls class="media-video">
                                        <source src="<?= e($post['video_url']) ?>" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="text-align: center; padding: 2rem;">
                        <p class="text-muted">No discussions yet. Be the first to post!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div>
        <!-- Members -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Members (<?= count($members) ?>)</h3>
            </div>
            <div class="card-body" style="padding: 0;">
                <?php foreach ($members as $member): ?>
                    <div style="padding: 1rem; border-bottom: 1px solid var(--color-border); display: flex; align-items: center; gap: 0.75rem;">
                        <a href="<?= profileUrl($member['id']) ?>" class="user-avatar" style="width: 32px; height: 32px; font-size: 0.75rem;">
                            <?php if (!empty($member['avatar_url'])): ?>
                                <img src="<?= e($member['avatar_url']) ?>" alt="Avatar" style="width:100%; height:100%; object-fit:cover; border-radius:50%; display:block;">
                            <?php else: ?>
                                <?= strtoupper(substr($member['full_name'] ?? 'U', 0, 1)) ?>
                            <?php endif; ?>
                        </a>
                        <div style="flex: 1;">
                            <div style="font-weight: 600; font-size: 0.875rem;"><?= e($member['full_name']) ?></div>
                            <small class="text-muted"><?= ucfirst($member['role']) ?></small>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/dashboard_footer.php'; ?>
