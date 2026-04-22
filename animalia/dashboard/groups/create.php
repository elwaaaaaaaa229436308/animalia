<?php
/**
 * HerdLink - Create Group
 */

require_once __DIR__ . '/../../config/config.php';

$pageTitle = 'Create Group - ' . SITE_NAME;
$pageHeading = 'Create Group';
$currentPage = 'groups';

require_once __DIR__ . '/../../includes/dashboard_header.php';

$userId = getCurrentUserId();
$error = '';
$success = '';

// Handle form submission
if (isPost()) {
    $name = trim(post('name', ''));
    $description = trim(post('description', ''));
    $category = post('category', 'other');
    $isPrivate = post('is_private') === '1' ? 1 : 0;
    $imageUrl = '';
    
    if (empty($name)) {
        $error = 'Please enter group name.';
    } elseif (strlen($name) < 3) {
        $error = 'Group name must be at least 3 characters.';
    } else {
        // Check if group name already exists
        $existing = fetchOne("SELECT id FROM community_groups WHERE LOWER(name) = LOWER(?)", [$name]);
        if ($existing) {
            $error = 'A group with this name already exists.';
        } else {
            // Handle image upload
            if (!empty($_FILES['image']['name'])) {
                $result = uploadFile($_FILES['image'], 'groups');
                if ($result['success']) {
                    $imageUrl = $result['url'];
                } else {
                    $error = $result['error'];
                }
            }
            
            if (!$error) {
                $groupId = insert('community_groups', [
                    'name' => $name,
                    'description' => $description,
                    'category' => $category,
                    'owner_id' => $userId,
                    'image_url' => $imageUrl ?: null,
                    'is_private' => $isPrivate,
                    'members_count' => 1,
                    'created_at' => date('Y-m-d H:i:s')
                ]);
                
                if ($groupId) {
                    // Add owner as member
                    insert('group_members', [
                        'group_id' => $groupId,
                        'user_id' => $userId,
                        'role' => 'owner',
                        'joined_at' => date('Y-m-d H:i:s')
                    ]);
                    
                    flash('success', 'Group created successfully!');
                    redirect(url('dashboard/groups/view.php?id=' . $groupId));
                } else {
                    $error = 'Failed to create group.';
                }
            }
        }
    }
}
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Create Group</h1>
        <p class="page-description">Start a new community group</p>
    </div>
    <div class="page-actions">
        <a href="<?= url('dashboard/groups') ?>" class="btn btn-outline">
            Back to Groups
        </a>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger mb-4"><?= e($error) ?></div>
<?php endif; ?>

<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <h3 class="card-title">New Group Details</h3>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label class="form-label" for="name">Group Name *</label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    class="form-input"
                    placeholder="e.g., Dairy Farmers Unite"
                    value="<?= e(post('name', '')) ?>"
                    required
                >
                <span class="form-hint">3-50 characters</span>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="description">Description</label>
                <textarea 
                    id="description" 
                    name="description" 
                    class="form-textarea"
                    placeholder="What is this group about?"
                    rows="4"
                ><?= e(post('description', '')) ?></textarea>
            </div>
            
            <div class="grid grid-2">
                <div class="form-group">
                    <label class="form-label" for="category">Category *</label>
                    <select id="category" name="category" class="form-select">
                        <option value="breed" <?= post('category') === 'breed' ? 'selected' : '' ?>>Breed-Specific</option>
                        <option value="location" <?= post('category') === 'location' ? 'selected' : '' ?>>Location-Based</option>
                        <option value="topic" <?= post('category', 'other') === 'topic' ? 'selected' : '' ?>>Topic</option>
                        <option value="professional" <?= post('category') === 'professional' ? 'selected' : '' ?>>Professional</option>
                        <option value="hobby" <?= post('category') === 'hobby' ? 'selected' : '' ?>>Hobby</option>
                        <option value="other" <?= post('category', 'other') === 'other' ? 'selected' : '' ?>>Other</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="is_private">Privacy</label>
                    <select id="is_private" name="is_private" class="form-select">
                        <option value="0" <?= post('is_private') !== '1' ? 'selected' : '' ?>>Public - Anyone can join</option>
                        <option value="1" <?= post('is_private') === '1' ? 'selected' : '' ?>>Private - Invite only</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="image">Group Image</label>
                <input 
                    type="file" 
                    id="image" 
                    name="image" 
                    class="form-input"
                    accept="image/*"
                >
                <span class="form-hint">JPG, PNG or GIF. Max 5MB.</span>
            </div>
            
            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">Create Group</button>
                <a href="<?= url('dashboard/groups') ?>" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/dashboard_footer.php'; ?>
