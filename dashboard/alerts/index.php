<?php
/**
 * HerdLink - Alerts List
 */

require_once __DIR__ . '/../../config/config.php';

$pageTitle = 'Alerts - ' . SITE_NAME;
$pageHeading = 'Alerts';
$currentPage = 'alerts';

require_once __DIR__ . '/../../includes/dashboard_header.php';

$userId = getCurrentUserId();

// Get filter
$filter = get('filter', 'active');

// Build query
$sql = "SELECT sa.*, a.name as animal_name, a.id as animal_id
        FROM smart_alerts sa
        LEFT JOIN animals a ON sa.animal_id = a.id
        WHERE sa.user_id = ?";

$params = [$userId];

if ($filter === 'active') {
    $sql .= " AND sa.is_completed = FALSE";
} elseif ($filter === 'completed') {
    $sql .= " AND sa.is_completed = TRUE";
}

$sql .= " ORDER BY sa.due_date ASC";

$alerts = fetchAll($sql, $params);

// Count by status
$activeCount = fetchValue("SELECT COUNT(*) FROM smart_alerts WHERE user_id = ? AND is_completed = FALSE", [$userId]);
$completedCount = fetchValue("SELECT COUNT(*) FROM smart_alerts WHERE user_id = ? AND is_completed = TRUE", [$userId]);
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Alerts & Reminders</h1>
        <p class="page-description">Keep track of important tasks and deadlines</p>
    </div>
    <div class="page-actions">
        <a href="<?= url('dashboard/alerts/add.php') ?>" class="btn btn-primary">
            + Create Alert
        </a>
    </div>
</div>

<!-- Filters -->
<div class="filters mb-4">
    <div class="filter-buttons">
        <a href="<?= url('dashboard/alerts?filter=active') ?>" 
           class="btn btn-outline btn-sm <?= $filter === 'active' ? 'active' : '' ?>">
            Active (<?= $activeCount ?>)
        </a>
        <a href="<?= url('dashboard/alerts?filter=completed') ?>" 
           class="btn btn-outline btn-sm <?= $filter === 'completed' ? 'active' : '' ?>">
            Completed (<?= $completedCount ?>)
        </a>
        <a href="<?= url('dashboard/alerts?filter=all') ?>" 
           class="btn btn-outline btn-sm <?= $filter === 'all' ? 'active' : '' ?>">
            All
        </a>
    </div>
</div>

<?php if (!empty($alerts)): ?>
    <div class="card">
        <div class="card-body" style="padding: 0;">
            <?php foreach ($alerts as $index => $alert): ?>
                <?php 
                    $isOverdue = !$alert['is_completed'] && strtotime($alert['due_date']) < strtotime('today');
                ?>
                <div class="list-item" style="padding: 1rem 1.25rem; <?= $index > 0 ? 'border-top: 1px solid var(--color-border);' : '' ?>">
                    <form method="POST" action="<?= url('dashboard/alerts/toggle.php') ?>" style="margin: 0;">
                        <input type="hidden" name="id" value="<?= $alert['id'] ?>">
                        <input type="hidden" name="completed" value="<?= $alert['is_completed'] ? '0' : '1' ?>">
                        <button type="submit" class="btn btn-ghost btn-icon" style="width: 2rem; height: 2rem; border-radius: 50%; <?= $alert['is_completed'] ? 'background-color: var(--color-primary); color: white;' : 'border: 2px solid var(--color-border);' ?>">
                            <?= $alert['is_completed'] ? '&#x2713;' : '' ?>
                        </button>
                    </form>
                    
                    <div class="list-item-content" style="<?= $alert['is_completed'] ? 'opacity: 0.5; text-decoration: line-through;' : '' ?>">
                        <div class="list-item-title">
                            <?= e($alert['title']) ?>
                            <?php if ($isOverdue): ?>
                                <span class="badge badge-danger" style="margin-left: 0.5rem;">Overdue</span>
                            <?php endif; ?>
                        </div>
                        <div class="list-item-subtitle">
                            <?php if ($alert['animal_name']): ?>
                                <a href="<?= url('dashboard/animals/view.php?id=' . $alert['animal_id']) ?>"><?= e($alert['animal_name']) ?></a> &bull;
                            <?php endif; ?>
                            <?= e(ucfirst($alert['alert_type'])) ?> &bull;
                            Due: <?= formatDate($alert['due_date']) ?>
                        </div>
                    </div>
                    
                    <span class="badge <?= getPriorityClass($alert['priority']) ?>">
                        <?= e($alert['priority']) ?>
                    </span>
                    
                    <a href="<?= url('dashboard/alerts/edit.php?id=' . $alert['id']) ?>" class="btn btn-ghost btn-sm">Edit</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php else: ?>
    <div class="card">
        <div class="card-body">
            <div class="empty-state">
                <div class="empty-state-icon">&#x1F514;</div>
                <h3>No <?= $filter !== 'all' ? $filter : '' ?> alerts</h3>
                <p>Create alerts to never miss important tasks for your animals.</p>
                <a href="<?= url('dashboard/alerts/add.php') ?>" class="btn btn-primary">
                    + Create alert
                </a>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/dashboard_footer.php'; ?>
