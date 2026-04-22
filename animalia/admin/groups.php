<?php
/**
 * HerdLink - Admin Groups Management
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

// Check if user is admin
$user = getCurrentUser();
if ($user['role'] !== 'admin') {
    header('HTTP/1.1 403 Forbidden');
    die('Access denied. Admin only.');
}

$pageTitle = 'Groups Management - ' . SITE_NAME;
require_once __DIR__ . '/../includes/dashboard_header.php';

// Handle group deletion
if (isPost() && post('action') === 'delete_group') {
    $groupId = (int) post('group_id', 0);
    
    if ($groupId) {
        query("DELETE FROM group_posts WHERE group_id = ?", [$groupId]);
        query("DELETE FROM group_members WHERE group_id = ?", [$groupId]);
        query("DELETE FROM community_groups WHERE id = ?", [$groupId]);
        flash('success', 'Group deleted!');
        redirect(url('admin/groups.php'));
    }
}

// Get all groups with member counts
$search = get('search', '');
$privacyFilter = get('privacy', '');

$sql = "
    SELECT 
        g.*,
        COUNT(DISTINCT m.user_id) as member_count,
        COUNT(DISTINCT p.id) as post_count
    FROM community_groups g
    LEFT JOIN group_members m ON g.id = m.group_id
    LEFT JOIN group_posts p ON g.id = p.group_id
    WHERE 1
";
$params = [];

if ($search) {
    $sql .= " AND (g.name LIKE ? OR g.description LIKE ?)";
    $params[] = "%{$search}%";
    $params[] = "%{$search}%";
}

if ($privacyFilter === 'private' || $privacyFilter === 'public') {
    $sql .= " AND g.is_private = ?";
    $params[] = ($privacyFilter === 'private' ? 1 : 0);
}

$sql .= " GROUP BY g.id ORDER BY g.created_at DESC";
$groups = fetchAll($sql, $params);

// Get statistics
$totalGroups = fetchValue("SELECT COUNT(*) FROM community_groups");
$publicGroups = fetchValue("SELECT COUNT(*) FROM community_groups WHERE is_private = 0");
$privateGroups = fetchValue("SELECT COUNT(*) FROM community_groups WHERE is_private = 1");
$totalMembers = fetchValue("SELECT COUNT(*) FROM group_members");
$totalPosts = fetchValue("SELECT COUNT(*) FROM group_posts");
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Groups Management</h1>
        <p class="page-description">Monitor and moderate community groups</p>
    </div>
    <div class="page-actions">
        <a href="<?= url('admin/index.php') ?>" class="btn btn-outline">Back to Dashboard</a>
    </div>
</div>

<!-- Statistics -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
    <div class="card">
        <div class="card-body">
            <div style="font-size: 0.875rem; color: var(--color-text-muted); margin-bottom: 0.5rem;">Total Groups</div>
            <div style="font-size: 2rem; font-weight: 700; color: var(--color-primary);"><?= $totalGroups ?></div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div style="font-size: 0.875rem; color: var(--color-text-muted); margin-bottom: 0.5rem;">Public Groups</div>
            <div style="font-size: 2rem; font-weight: 700; color: var(--color-success);"><?= $publicGroups ?></div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div style="font-size: 0.875rem; color: var(--color-text-muted); margin-bottom: 0.5rem;">Private Groups</div>
            <div style="font-size: 2rem; font-weight: 700; color: var(--color-warning);"><?= $privateGroups ?></div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div style="font-size: 0.875rem; color: var(--color-text-muted); margin-bottom: 0.5rem;">Total Members</div>
            <div style="font-size: 2rem; font-weight: 700; color: var(--color-info);"><?= $totalMembers ?></div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div style="font-size: 0.875rem; color: var(--color-text-muted); margin-bottom: 0.5rem;">Total Posts</div>
            <div style="font-size: 2rem; font-weight: 700; color: var(--color-secondary);"><?= $totalPosts ?></div>
        </div>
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
            <div class="form-group" style="flex: 0 0 200px; margin-bottom: 0;">
                <label class="form-label" for="privacy">Filter by Privacy</label>
                <select id="privacy" name="privacy" class="form-select">
                    <option value="">All Groups</option>
                    <option value="public" <?= $privacyFilter === 'public' ? 'selected' : '' ?>>Public</option>
                    <option value="private" <?= $privacyFilter === 'private' ? 'selected' : '' ?>>Private</option>
                </select>
            </div>
            <button type="submit" class="btn btn-outline">Filter</button>
        </form>
    </div>
</div>

<!-- Groups Table -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">All Groups (<?= count($groups) ?>)</h3>
    </div>
    <div class="card-body" style="padding: 0; overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid var(--color-border);">
                    <th style="text-align: left; padding: 1rem; font-weight: 600;">Name</th>
                    <th style="text-align: left; padding: 1rem; font-weight: 600;">Category</th>
                    <th style="text-align: center; padding: 1rem; font-weight: 600;">Privacy</th>
                    <th style="text-align: center; padding: 1rem; font-weight: 600;">Members</th>
                    <th style="text-align: center; padding: 1rem; font-weight: 600;">Posts</th>
                    <th style="text-align: left; padding: 1rem; font-weight: 600;">Created</th>
                    <th style="text-align: center; padding: 1rem; font-weight: 600;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($groups as $g): ?>
                    <tr style="border-bottom: 1px solid var(--color-border);">
                        <td style="padding: 1rem;">
                            <div style="font-weight: 500;"><?= e($g['name']) ?></div>
                            <div style="font-size: 0.875rem; color: var(--color-text-muted);"><?= truncate($g['description'], 50) ?></div>
                        </td>
                        <td style="padding: 1rem;"><?= ucfirst($g['category']) ?></td>
                        <td style="padding: 1rem; text-align: center;">
                            <span class="badge <?= $g['is_private'] ? 'badge-warning' : 'badge-success' ?>">
                                <?= $g['is_private'] ? 'Private' : 'Public' ?>
                            </span>
                        </td>
                        <td style="padding: 1rem; text-align: center;">
                            <strong><?= $g['member_count'] ?></strong>
                        </td>
                        <td style="padding: 1rem; text-align: center;">
                            <strong><?= $g['post_count'] ?></strong>
                        </td>
                        <td style="padding: 1rem;"><?= formatDate($g['created_at']) ?></td>
                        <td style="padding: 1rem; text-align: center;">
                            <a href="<?= url('dashboard/groups/view.php?id=' . $g['id']) ?>" class="btn btn-sm btn-outline" style="margin-right: 0.5rem;">View</a>
                            <form method="POST" style="display: inline;" onsubmit="return confirm('Delete this group? This cannot be undone.');">
                                <input type="hidden" name="action" value="delete_group">
                                <input type="hidden" name="group_id" value="<?= $g['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/dashboard_footer.php'; ?>
