<?php
/**
 * HerdLink - Admin Users Management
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

$pageTitle = 'Users Management - ' . SITE_NAME;
require_once __DIR__ . '/../includes/dashboard_header.php';

// Handle role update
if (isPost() && post('action') === 'update_role') {
    $targetUserId = (int) post('user_id', 0);
    $newRole = post('new_role', '');
    
    if ($targetUserId && in_array($newRole, ['owner', 'breeder', 'farm_manager', 'vet', 'admin'])) {
        query("UPDATE users SET role = ? WHERE id = ?", [$newRole, $targetUserId]);
        flash('success', 'User role updated!');
        redirect(url('admin/users.php'));
    }
}

// Get all users
$search = get('search', '');
$roleFilter = get('role', '');

$sql = "SELECT id, full_name, email, role, created_at FROM users WHERE 1";
$params = [];

if ($search) {
    $sql .= " AND (full_name LIKE ? OR email LIKE ?)";
    $params[] = "%{$search}%";
    $params[] = "%{$search}%";
}

if ($roleFilter) {
    $sql .= " AND role = ?";
    $params[] = $roleFilter;
}

$sql .= " ORDER BY created_at DESC";
$users = fetchAll($sql, $params);

// Get role counts
$roleCounts = [
    'owner' => fetchValue("SELECT COUNT(*) FROM users WHERE role = 'owner'"),
    'breeder' => fetchValue("SELECT COUNT(*) FROM users WHERE role = 'breeder'"),
    'farm_manager' => fetchValue("SELECT COUNT(*) FROM users WHERE role = 'farm_manager'"),
    'vet' => fetchValue("SELECT COUNT(*) FROM users WHERE role = 'vet'"),
    'admin' => fetchValue("SELECT COUNT(*) FROM users WHERE role = 'admin'"),
];
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Users Management</h1>
        <p class="page-description">Manage user accounts and roles</p>
    </div>
    <div class="page-actions">
        <a href="<?= url('admin/index.php') ?>" class="btn btn-outline">Back to Dashboard</a>
    </div>
</div>

<!-- Search & Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" style="display: flex; gap: 1rem; align-items: flex-end;">
            <div class="form-group" style="flex: 1; margin-bottom: 0;">
                <label class="form-label" for="search">Search Users</label>
                <input 
                    type="text" 
                    id="search" 
                    name="search" 
                    class="form-input"
                    placeholder="Search by name or email..."
                    value="<?= e($search) ?>"
                >
            </div>
            <div class="form-group" style="flex: 0 0 200px; margin-bottom: 0;">
                <label class="form-label" for="role">Filter by Role</label>
                <select id="role" name="role" class="form-select">
                    <option value="">All Roles</option>
                    <option value="owner" <?= $roleFilter === 'owner' ? 'selected' : '' ?>>Owner (<?= $roleCounts['owner'] ?>)</option>
                    <option value="breeder" <?= $roleFilter === 'breeder' ? 'selected' : '' ?>>Breeder (<?= $roleCounts['breeder'] ?>)</option>
                    <option value="farm_manager" <?= $roleFilter === 'farm_manager' ? 'selected' : '' ?>>Farm Manager (<?= $roleCounts['farm_manager'] ?>)</option>
                    <option value="vet" <?= $roleFilter === 'vet' ? 'selected' : '' ?>>Vet (<?= $roleCounts['vet'] ?>)</option>
                    <option value="admin" <?= $roleFilter === 'admin' ? 'selected' : '' ?>>Admin (<?= $roleCounts['admin'] ?>)</option>
                </select>
            </div>
            <button type="submit" class="btn btn-outline">Filter</button>
        </form>
    </div>
</div>

<!-- Users Table -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">All Users (<?= count($users) ?>)</h3>
    </div>
    <div class="card-body" style="padding: 0; overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid var(--color-border);">
                    <th style="text-align: left; padding: 1rem; font-weight: 600;">Name</th>
                    <th style="text-align: left; padding: 1rem; font-weight: 600;">Email</th>
                    <th style="text-align: left; padding: 1rem; font-weight: 600;">Role</th>
                    <th style="text-align: left; padding: 1rem; font-weight: 600;">Joined</th>
                    <th style="text-align: center; padding: 1rem; font-weight: 600;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr style="border-bottom: 1px solid var(--color-border);">
                        <td style="padding: 1rem;"><?= e($u['full_name']) ?></td>
                        <td style="padding: 1rem;"><?= e($u['email']) ?></td>
                        <td style="padding: 1rem;">
                            <span class="badge badge-secondary"><?= ucfirst($u['role']) ?></span>
                        </td>
                        <td style="padding: 1rem;"><?= formatDate($u['created_at']) ?></td>
                        <td style="padding: 1rem; text-align: center;">
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="action" value="update_role">
                                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                <select name="new_role" class="form-select" style="display: inline-block; width: auto;" onchange="this.form.submit();">
                                    <option value="">Change Role...</option>
                                    <option value="owner">Owner</option>
                                    <option value="breeder">Breeder</option>
                                    <option value="farm_manager">Farm Manager</option>
                                    <option value="vet">Vet</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/dashboard_footer.php'; ?>
