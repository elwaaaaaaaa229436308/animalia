<?php
/**
 * HerdLink - Farms List
 */

require_once __DIR__ . '/../../config/config.php';

$pageTitle = 'My Farms - ' . SITE_NAME;
$pageHeading = 'My Farms';
$currentPage = 'farms';

require_once __DIR__ . '/../../includes/dashboard_header.php';

$userId = getCurrentUserId();

// Get user's farms
$farms = fetchAll(
    "SELECT f.*, 
            (SELECT COUNT(*) FROM animals WHERE farm_id = f.id) as animals_count
     FROM farms f 
     WHERE f.owner_id = ? 
     ORDER BY f.created_at DESC",
    [$userId]
);
?>

<div class="page-header">
    <div>
        <h1 class="page-title">My Farms</h1>
        <p class="page-description">Manage your farms and properties</p>
    </div>
    <div class="page-actions">
        <a href="<?= url('dashboard/farms/add.php') ?>" class="btn btn-primary">
            + Add Farm
        </a>
    </div>
</div>

<?php if (!empty($farms)): ?>
    <div class="grid grid-3">
        <?php foreach ($farms as $farm): ?>
            <a href="<?= url('dashboard/farms/view.php?id=' . $farm['id']) ?>" class="card card-clickable">
                <div style="height: 150px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); display: flex; align-items: center; justify-content: center;">
                    <?php if ($farm['cover_image']): ?>
                        <img src="<?= e($farm['cover_image']) ?>" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                    <?php else: ?>
                        <span style="font-size: 3rem; color: white;">&#x1F3E1;</span>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <h3 class="card-title"><?= e($farm['name']) ?></h3>
                    <p class="text-sm text-muted">
                        <?= e($farm['farm_type'] ? ucfirst($farm['farm_type']) . ' Farm' : 'Farm') ?>
                        <?php if ($farm['city']): ?>
                            &bull; <?= e($farm['city']) ?><?= $farm['state'] ? ', ' . e($farm['state']) : '' ?>
                        <?php endif; ?>
                    </p>
                    <div class="flex gap-3 mt-3">
                        <span class="text-sm">
                            <strong><?= $farm['animals_count'] ?></strong> animals
                        </span>
                        <?php if ($farm['size_acres']): ?>
                            <span class="text-sm text-muted">
                                <?= $farm['size_acres'] ?> acres
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="card">
        <div class="card-body">
            <div class="empty-state">
                <div class="empty-state-icon">&#x1F3E1;</div>
                <h3>No farms yet</h3>
                <p>Create your first farm to organize your animals by location.</p>
                <a href="<?= url('dashboard/farms/add.php') ?>" class="btn btn-primary">
                    + Add your first farm
                </a>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/dashboard_footer.php'; ?>
