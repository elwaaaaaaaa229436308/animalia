<?php
/**
 * HerdLink - Community Groups
 */

require_once __DIR__ . '/../../config/config.php';

$pageTitle = 'Groups - ' . SITE_NAME;
$pageHeading = 'Community Groups';
$currentPage = 'groups';

require_once __DIR__ . '/../../includes/dashboard_header.php';

$userId = getCurrentUserId();
$filter = get('filter', 'all');
$search = get('search', '');

// Get all groups or user's groups based on filter
if ($filter === 'my-groups') {
    $groups = getUserGroups($userId);
} else {
    $groups = getAllGroups();
}

// Filter private groups - only show if user is a member or it's public
$groups = array_filter($groups, function($group) use ($userId) {
    if (!$group['is_private']) {
        return true; // Show all public groups
    }
    // For private groups, only show if user is a member
    return isGroupMember($group['id'], $userId);
});

// Filter by search
if ($search) {
    $groups = array_filter($groups, function($group) use ($search) {
        return stripos($group['name'], $search) !== false || stripos($group['description'], $search) !== false;
    });
}

// Count user's groups
$userGroupsCount = count(getUserGroups($userId));
$allGroupsCount = count(getAllGroups());
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Community Groups</h1>
        <p class="page-description">Join groups, connect with farmers, and share experiences</p>
    </div>
    <div class="page-actions">
        <a href="<?= url('dashboard/groups/create.php') ?>" class="btn btn-primary">
            + Create Group
        </a>
    </div>
</div>

<!-- Search & Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" style="display: flex; gap: 1rem; align-items: flex-end;">
            <div class="form-group" style="flex: 1; margin-bottom: 0;">
                <label class="form-label" for="search">Search Groups</label>
                <input 
                    type="text" 
                    id="search" 
                    name="search" 
                    class="form-input"
                    placeholder="Search by name or description..."
                    value="<?= e($search) ?>"
                >
            </div>
            <button type="submit" class="btn btn-outline">Search</button>
        </form>
    </div>
</div>

<!-- Filter Tabs -->
<div class="filters mb-4">
    <div class="filter-buttons">
        <a href="<?= url('dashboard/groups?filter=all') ?>" 
           class="btn btn-outline btn-sm <?= $filter === 'all' ? 'active' : '' ?>">
            All Groups (<?= $allGroupsCount ?>)
        </a>
        <a href="<?= url('dashboard/groups?filter=my-groups') ?>" 
           class="btn btn-outline btn-sm <?= $filter === 'my-groups' ? 'active' : '' ?>">
            My Groups (<?= $userGroupsCount ?>)
        </a>
    </div>
</div>

<?php if (!empty($groups)): ?>
    <div class="grid grid-3">
        <?php foreach ($groups as $group): ?>
            <a href="<?= url('dashboard/groups/view.php?id=' . $group['id']) ?>" style="text-decoration: none; color: inherit;">
                <div class="card">
                    <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 1.5rem; border-radius: 8px 8px 0 0;">
                        <?php if ($group['image_url']): ?>
                            <img src="<?= e($group['image_url']) ?>" alt="<?= e($group['name']) ?>" style="width: 100%; height: 150px; object-fit: cover; border-radius: 4px;">
                        <?php else: ?>
                            <div style="width: 100%; height: 150px; background: rgba(255,255,255,0.1); border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                                👥
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <h3 class="card-title" style="margin-top: 0;"><?= e($group['name']) ?></h3>
                        <p class="text-muted text-sm" style="margin-bottom: 1rem; height: 2.5rem; overflow: hidden;">
                            <?= truncate($group['description'] ?? 'No description', 100) ?>
                        </p>
                        <div style="display: flex; gap: 0.5rem; margin-bottom: 1rem; flex-wrap: wrap;">
                            <span class="badge badge-secondary"><?= e(ucfirst($group['category'])) ?></span>
                            <?php if ($group['is_private']): ?>
                                <span class="badge badge-warning">Private</span>
                            <?php else: ?>
                                <span class="badge badge-info">Public</span>
                            <?php endif; ?>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 1rem; border-top: 1px solid var(--color-border);">
                            <small class="text-muted">
                                👥 <?= $group['member_count'] ?? 1 ?> members
                            </small>
                            <small class="text-muted">By <?= e($group['owner_name']) ?></small>
                        </div>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="card">
        <div class="card-body">
            <div class="empty-state">
                <div class="empty-state-icon">👥</div>
                <h3><?= $filter === 'all' ? 'No groups found' : 'No groups joined yet' ?></h3>
                <p><?= $filter === 'all' ? 'Create a new group or search for existing ones.' : 'Join a group or create your own community.' ?></p>
                <a href="<?= url('dashboard/groups/create.php') ?>" class="btn btn-primary">
                    + Create Group
                </a>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/dashboard_footer.php'; ?>
