<?php
/**
 * HerdLink - Admin Dashboard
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

$pageTitle = 'Admin Dashboard - ' . SITE_NAME;
require_once __DIR__ . '/../includes/dashboard_header.php';

// Get statistics
$totalUsers = fetchValue("SELECT COUNT(*) FROM users");
$totalGroups = fetchValue("SELECT COUNT(*) FROM community_groups");
$totalPosts = fetchValue("SELECT COUNT(*) FROM community_posts");
$totalAnimals = fetchValue("SELECT COUNT(*) FROM animals");
$activeListings = fetchValue("SELECT COUNT(*) FROM marketplace_listings WHERE status = 'active'");

// Get recent users
$recentUsers = fetchAll(
    "SELECT id, full_name, email, role, created_at FROM users ORDER BY created_at DESC LIMIT 10"
);

// Get top groups
$topGroups = fetchAll(
    "SELECT cg.*, u.full_name as owner_name, (SELECT COUNT(*) FROM group_members WHERE group_id = cg.id) as member_count
     FROM community_groups cg
     JOIN users u ON cg.owner_id = u.id
     ORDER BY member_count DESC LIMIT 5"
);
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Admin Dashboard</h1>
        <p class="page-description">Manage the community and monitor activity</p>
    </div>
</div>

<!-- Statistics Cards -->
<div class="grid grid-4 mb-4">
    <div class="card">
        <div class="card-body">
            <div class="text-muted text-sm mb-2">Total Users</div>
            <div style="font-size: 2rem; font-weight: 700;"><?= $totalUsers ?></div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            <div class="text-muted text-sm mb-2">Community Groups</div>
            <div style="font-size: 2rem; font-weight: 700;"><?= $totalGroups ?></div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            <div class="text-muted text-sm mb-2">Community Posts</div>
            <div style="font-size: 2rem; font-weight: 700;"><?= $totalPosts ?></div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            <div class="text-muted text-sm mb-2">Active Listings</div>
            <div style="font-size: 2rem; font-weight: 700;"><?= $activeListings ?></div>
        </div>
    </div>
</div>

<div class="grid grid-2">
    <!-- Recent Users -->
    <div class="card">
        <div class="card-header">
            <div class="flex-between">
                <h3 class="card-title">Recent Users</h3>
                <a href="<?= url('admin/users.php') ?>" class="btn btn-outline btn-sm">View All</a>
            </div>
        </div>
        <div class="card-body" style="padding: 0;">
            <?php foreach ($recentUsers as $recentUser): ?>
                <div style="padding: 1rem; border-bottom: 1px solid var(--color-border); display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <div style="font-weight: 600;"><?= e($recentUser['full_name']) ?></div>
                        <small class="text-muted"><?= e($recentUser['email']) ?></small>
                    </div>
                    <span class="badge badge-secondary"><?= ucfirst($recentUser['role']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- Top Groups -->
    <div class="card">
        <div class="card-header">
            <div class="flex-between">
                <h3 class="card-title">Top Groups</h3>
                <a href="<?= url('admin/groups.php') ?>" class="btn btn-outline btn-sm">View All</a>
            </div>
        </div>
        <div class="card-body" style="padding: 0;">
            <?php foreach ($topGroups as $group): ?>
                <div style="padding: 1rem; border-bottom: 1px solid var(--color-border);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                        <strong><?= e($group['name']) ?></strong>
                        <span class="text-muted"><?= $group['member_count'] ?> members</span>
                    </div>
                    <small class="text-muted">by <?= e($group['owner_name']) ?></small>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/dashboard_footer.php'; ?>
