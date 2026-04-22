<?php
/**
 * HerdLink - View Animal
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

requireLogin();

$userId = getCurrentUserId();
$animalId = get('id');

if (!$animalId) {
    flash('error', 'Animal not found.');
    redirect(url('dashboard/animals'));
}

// Get animal details
$animal = fetchOne(
    "SELECT a.*, s.name as species_name, s.icon as species_icon, 
            b.name as breed_name, f.name as farm_name
     FROM animals a
     LEFT JOIN species s ON a.species_id = s.id
     LEFT JOIN breeds b ON a.breed_id = b.id
     LEFT JOIN farms f ON a.farm_id = f.id
     WHERE a.id = ? AND a.owner_id = ?",
    [$animalId, $userId]
);

if (!$animal) {
    flash('error', 'Animal not found or you don\'t have permission to view it.');
    redirect(url('dashboard/animals'));
}

// Get photos
$photos = fetchAll(
    "SELECT * FROM animal_photos WHERE animal_id = ? ORDER BY is_primary DESC, uploaded_at DESC",
    [$animalId]
);

// Get health records
$healthRecords = fetchAll(
    "SELECT * FROM health_records WHERE animal_id = ? ORDER BY date_performed DESC LIMIT 5",
    [$animalId]
);

// Get alerts
$alerts = fetchAll(
    "SELECT * FROM smart_alerts WHERE animal_id = ? AND is_completed = FALSE ORDER BY due_date ASC LIMIT 5",
    [$animalId]
);

$pageTitle = $animal['name'] . ' - ' . SITE_NAME;
$pageHeading = $animal['name'];
$currentPage = 'animals';

require_once __DIR__ . '/../../includes/dashboard_header.php';
?>

<div class="page-header">
    <div>
        <a href="<?= url('dashboard/animals') ?>" class="btn btn-ghost btn-sm mb-2">&larr; Back to Animals</a>
        <h1 class="page-title"><?= e($animal['name']) ?></h1>
        <p class="page-description">
            <?= e($animal['species_name'] ?? 'Unknown species') ?>
            <?php if ($animal['breed_name']): ?>
                - <?= e($animal['breed_name']) ?>
            <?php endif; ?>
        </p>
    </div>
    <div class="page-actions">
        <a href="<?= url('dashboard/animals/edit.php?id=' . $animal['id']) ?>" class="btn btn-outline">Edit</a>
        <a href="<?= url('dashboard/animals/delete.php?id=' . $animal['id']) ?>" 
           class="btn btn-danger"
           data-confirm="Are you sure you want to delete this animal?">
            Delete
        </a>
    </div>
</div>

<div class="grid grid-2">
    <!-- Left Column: Image & Basic Info -->
    <div>
        <!-- Main Photo -->
        <div class="card mb-4">
            <div style="aspect-ratio: 4/3; background-color: var(--color-background); display: flex; align-items: center; justify-content: center; overflow: hidden;">
                <?php if (!empty($photos)): ?>
                    <img src="<?= e($photos[0]['url']) ?>" alt="<?= e($animal['name']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                <?php else: ?>
                    <span style="font-size: 5rem;"><?= e($animal['species_icon'] ?? '&#x1F43E;') ?></span>
                <?php endif; ?>
            </div>
            
            <?php if (count($photos) > 1): ?>
                <div class="card-body" style="display: flex; gap: 0.5rem; overflow-x: auto;">
                    <?php foreach ($photos as $photo): ?>
                        <img src="<?= e($photo['url']) ?>" alt="" style="width: 60px; height: 60px; object-fit: cover; border-radius: var(--radius-sm); cursor: pointer;">
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Basic Info Card -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Basic Information</h3>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <td class="text-muted" style="width: 40%;">Status</td>
                        <td><span class="badge <?= getStatusClass($animal['status']) ?>"><?= e($animal['status']) ?></span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Gender</td>
                        <td><?= e(ucfirst($animal['gender'])) ?></td>
                    </tr>
                    <?php if ($animal['date_of_birth']): ?>
                    <tr>
                        <td class="text-muted">Date of Birth</td>
                        <td><?= formatDate($animal['date_of_birth']) ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if ($animal['tag_number']): ?>
                    <tr>
                        <td class="text-muted">Tag Number</td>
                        <td><?= e($animal['tag_number']) ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if ($animal['microchip_id']): ?>
                    <tr>
                        <td class="text-muted">Microchip ID</td>
                        <td><?= e($animal['microchip_id']) ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if ($animal['weight']): ?>
                    <tr>
                        <td class="text-muted">Weight</td>
                        <td><?= e($animal['weight']) ?> <?= e($animal['weight_unit'] ?? 'kg') ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if ($animal['color']): ?>
                    <tr>
                        <td class="text-muted">Color/Markings</td>
                        <td><?= e($animal['color']) ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if ($animal['farm_name']): ?>
                    <tr>
                        <td class="text-muted">Farm</td>
                        <td><?= e($animal['farm_name']) ?></td>
                    </tr>
                    <?php endif; ?>
                </table>
                
                <?php if ($animal['description']): ?>
                    <hr style="margin: 1rem 0; border: 0; border-top: 1px solid var(--color-border);">
                    <h4 class="text-sm text-muted mb-2">Description</h4>
                    <p><?= nl2br(e($animal['description'])) ?></p>
                <?php endif; ?>
            </div>
        </div>
        
        <?php if ($animal['is_for_sale']): ?>
        <div class="card mt-4" style="border-color: var(--color-primary);">
            <div class="card-body">
                <div class="flex-between">
                    <div>
                        <span class="badge badge-primary">For Sale</span>
                        <?php if ($animal['sale_price']): ?>
                            <p class="text-lg" style="font-weight: 700; color: var(--color-primary); margin-top: 0.5rem;">
                                <?= formatCurrency($animal['sale_price']) ?>
                            </p>
                        <?php endif; ?>
                    </div>
                    <a href="<?= url('dashboard/marketplace/create.php?animal_id=' . $animal['id']) ?>" class="btn btn-primary btn-sm">
                        Create Listing
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Right Column: Health & Alerts -->
    <div>
        <!-- Health Records -->
        <div class="card mb-4">
            <div class="card-header flex-between">
                <h3 class="card-title">Health Records</h3>
                <a href="<?= url('dashboard/health/add.php?animal_id=' . $animal['id']) ?>" class="btn btn-primary btn-sm">+ Add Record</a>
            </div>
            <div class="card-body">
                <?php if (!empty($healthRecords)): ?>
                    <?php foreach ($healthRecords as $record): ?>
                        <div class="list-item">
                            <div class="list-item-icon" style="background-color: var(--color-primary-light); color: var(--color-primary-dark);">
                                &#x2764;
                            </div>
                            <div class="list-item-content">
                                <div class="list-item-title"><?= e($record['title']) ?></div>
                                <div class="list-item-subtitle">
                                    <?= e($record['record_type']) ?> &bull; <?= formatDate($record['date_performed']) ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <a href="<?= url('dashboard/health?animal_id=' . $animal['id']) ?>" class="btn btn-ghost btn-sm mt-3" style="width: 100%;">
                        View all records &rarr;
                    </a>
                <?php else: ?>
                    <div class="text-center text-muted" style="padding: 2rem 0;">
                        <p>No health records yet.</p>
                        <a href="<?= url('dashboard/health/add.php?animal_id=' . $animal['id']) ?>" class="btn btn-outline btn-sm mt-2">
                            + Add first record
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Alerts -->
        <div class="card">
            <div class="card-header flex-between">
                <h3 class="card-title">Alerts & Reminders</h3>
                <a href="<?= url('dashboard/alerts/add.php?animal_id=' . $animal['id']) ?>" class="btn btn-primary btn-sm">+ Add Alert</a>
            </div>
            <div class="card-body">
                <?php if (!empty($alerts)): ?>
                    <?php foreach ($alerts as $alert): ?>
                        <div class="list-item">
                            <div class="list-item-icon" style="background-color: #fef3c7; color: #d97706;">
                                &#x1F514;
                            </div>
                            <div class="list-item-content">
                                <div class="list-item-title"><?= e($alert['title']) ?></div>
                                <div class="list-item-subtitle">
                                    <?= e($alert['alert_type']) ?> &bull; Due: <?= formatDate($alert['due_date']) ?>
                                </div>
                            </div>
                            <span class="badge <?= getPriorityClass($alert['priority']) ?>">
                                <?= e($alert['priority']) ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center text-muted" style="padding: 2rem 0;">
                        <p>No active alerts.</p>
                        <a href="<?= url('dashboard/alerts/add.php?animal_id=' . $animal['id']) ?>" class="btn btn-outline btn-sm mt-2">
                            + Create alert
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/dashboard_footer.php'; ?>
