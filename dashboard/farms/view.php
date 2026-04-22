<?php
/**
 * HerdLink - View Farm
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

requireLogin();

$userId = getCurrentUserId();
$farmId = get('id');

if (!$farmId) {
    flash('error', 'Farm not found.');
    redirect(url('dashboard/farms'));
}

// Get farm details
$farm = fetchOne(
    "SELECT f.* FROM farms f WHERE f.id = ? AND f.owner_id = ?",
    [$farmId, $userId]
);

if (!$farm) {
    flash('error', 'Farm not found or access denied.');
    redirect(url('dashboard/farms'));
}

// Get animals in this farm
$animals = fetchAll(
    "SELECT a.*, s.name as species_name, s.icon as species_icon, b.name as breed_name,
            (SELECT url FROM animal_photos WHERE animal_id = a.id AND is_primary = 1 LIMIT 1) as primary_photo
     FROM animals a
     LEFT JOIN species s ON a.species_id = s.id
     LEFT JOIN breeds b ON a.breed_id = b.id
     WHERE a.farm_id = ?
     ORDER BY a.name",
    [$farmId]
);

$pageTitle = $farm['name'] . ' - ' . SITE_NAME;
$pageHeading = $farm['name'];
$currentPage = 'farms';

require_once __DIR__ . '/../../includes/dashboard_header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title"><?= e($farm['name']) ?></h1>
        <p class="page-description">
            <?= e($farm['farm_type'] ? ucfirst($farm['farm_type']) . ' Farm' : 'Farm') ?>
            <?php if ($farm['city']): ?>
                &bull; <?= e($farm['city']) ?><?= $farm['state'] ? ', ' . e($farm['state']) : '' ?>
            <?php endif; ?>
        </p>
    </div>
    <div class="page-actions">
        <a href="<?= url('dashboard/farms/edit.php?id=' . $farm['id']) ?>" class="btn btn-outline">Edit Farm</a>
        <a href="<?= url('dashboard/farms') ?>" class="btn btn-outline">Back to Farms</a>
    </div>
</div>

<?php if (hasFlash('success')): ?>
    <div class="alert alert-success"><?= flash('success') ?></div>
<?php endif; ?>

<div class="grid grid-3">
    <!-- Farm Info Card -->
    <div class="card" style="grid-column: span 2;">
        <?php if ($farm['cover_image']): ?>
            <div style="height: 200px; overflow: hidden;">
                <img src="<?= e($farm['cover_image']) ?>" alt="" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
        <?php else: ?>
            <div style="height: 200px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); display: flex; align-items: center; justify-content: center;">
                <span style="font-size: 4rem; color: white;">&#x1F3E1;</span>
            </div>
        <?php endif; ?>
        
        <div class="card-body">
            <?php if ($farm['description']): ?>
                <p class="mb-4"><?= e($farm['description']) ?></p>
            <?php endif; ?>
            
            <div class="grid grid-2">
                <div>
                    <h4 class="text-sm text-muted mb-2">Location</h4>
                    <p>
                        <?php if ($farm['address']): ?><?= e($farm['address']) ?><br><?php endif; ?>
                        <?php if ($farm['city'] || $farm['state']): ?>
                            <?= e($farm['city']) ?><?= $farm['city'] && $farm['state'] ? ', ' : '' ?><?= e($farm['state']) ?>
                            <?php if ($farm['postal_code']): ?> <?= e($farm['postal_code']) ?><?php endif; ?>
                            <br>
                        <?php endif; ?>
                        <?php if ($farm['country']): ?><?= e($farm['country']) ?><?php endif; ?>
                        <?php if (!$farm['address'] && !$farm['city'] && !$farm['country']): ?>
                            <span class="text-muted">No location set</span>
                        <?php endif; ?>
                    </p>
                </div>
                <div>
                    <h4 class="text-sm text-muted mb-2">Details</h4>
                    <p>
                        <?php if ($farm['size_acres']): ?>
                            <strong>Size:</strong> <?= $farm['size_acres'] ?> acres<br>
                        <?php endif; ?>
                        <?php if ($farm['established_date']): ?>
                            <strong>Established:</strong> <?= formatDate($farm['established_date']) ?><br>
                        <?php endif; ?>
                        <strong>Added:</strong> <?= formatDate($farm['created_at']) ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Card -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Statistics</h3>
        </div>
        <div class="card-body">
            <div class="stat-item mb-4">
                <div class="stat-number"><?= count($animals) ?></div>
                <div class="stat-label">Animals</div>
            </div>
            
            <a href="<?= url('dashboard/animals/add.php?farm_id=' . $farm['id']) ?>" class="btn btn-primary btn-block">
                + Add Animal
            </a>
        </div>
    </div>
</div>

<!-- Animals Section -->
<div class="card mt-4">
    <div class="card-header">
        <h3 class="card-title">Animals in this Farm</h3>
    </div>
    
    <?php if (!empty($animals)): ?>
        <div class="card-body">
            <div class="grid grid-3">
                <?php foreach ($animals as $animal): ?>
                    <a href="<?= url('dashboard/animals/view.php?id=' . $animal['id']) ?>" class="card card-clickable">
                        <div style="height: 120px; background: var(--color-surface); display: flex; align-items: center; justify-content: center; overflow: hidden;">
                            <?php if ($animal['primary_photo']): ?>
                                <img src="<?= e($animal['primary_photo']) ?>" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <span style="font-size: 2rem;"><?= e($animal['species_icon'] ?? '&#x1F43E;') ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <h4 class="card-title"><?= e($animal['name']) ?></h4>
                            <p class="text-sm text-muted">
                                <?= e($animal['species_name'] ?? 'Unknown species') ?>
                                <?php if ($animal['breed_name']): ?> &bull; <?= e($animal['breed_name']) ?><?php endif; ?>
                            </p>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="card-body">
            <div class="empty-state">
                <div class="empty-state-icon">&#x1F43E;</div>
                <h3>No animals yet</h3>
                <p>Add animals to this farm to get started.</p>
                <a href="<?= url('dashboard/animals/add.php?farm_id=' . $farm['id']) ?>" class="btn btn-primary">
                    + Add Animal
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../../includes/dashboard_footer.php'; ?>
