<?php
/**
 * Animalia - Dashboard Home
 */

require_once __DIR__ . '/../config/config.php';

$pageTitle = 'Dashboard - ' . SITE_NAME;
$pageHeading = 'Dashboard';
$currentPage = 'dashboard';

require_once __DIR__ . '/../includes/dashboard_header.php';

$userId = getCurrentUserId();

// Get stats
$animalsCount = getUserAnimalsCount($userId);
$farmsCount = getUserFarmsCount($userId);
$alertsCount = getUserActiveAlertsCount($userId);
$listingsCount = getUserActiveListingsCount($userId);

// Get recent animals
$recentAnimals = getUserAnimals($userId, 5);

// Get upcoming alerts
$upcomingAlerts = getUpcomingAlerts($userId, 5);
?>

<!-- Welcome Section -->
<div class="page-header">
    <div>
        <h1 class="page-title">Welcome back, <?= e($currentUser['full_name'] ?? 'User') ?>!</h1>
        <p class="page-description">Here's an overview of your animals and farms.</p>
    </div>
    <div class="page-actions">
        <a href="<?= url('dashboard/animals/add.php') ?>" class="btn btn-primary">
            + Add Animal
        </a>
    </div>
</div>

<!-- Stats Cards -->
<div class="stats-cards">
    <a href="<?= url('dashboard/animals') ?>" class="card card-clickable stat-card">
        <div class="stat-card-icon green">&#x1F43E;</div>
        <div class="stat-card-value"><?= $animalsCount ?></div>
        <div class="stat-card-label">Total Animals</div>
    </a>
    
    <a href="<?= url('dashboard/farms') ?>" class="card card-clickable stat-card">
        <div class="stat-card-icon blue">&#x1F3E1;</div>
        <div class="stat-card-value"><?= $farmsCount ?></div>
        <div class="stat-card-label">Farms</div>
    </a>
    
    <a href="<?= url('dashboard/alerts') ?>" class="card card-clickable stat-card">
        <div class="stat-card-icon yellow">&#x1F514;</div>
        <div class="stat-card-value"><?= $alertsCount ?></div>
        <div class="stat-card-label">Active Alerts</div>
    </a>
    
    <a href="<?= url('dashboard/marketplace') ?>" class="card card-clickable stat-card">
        <div class="stat-card-icon purple">&#x1F6D2;</div>
        <div class="stat-card-value"><?= $listingsCount ?></div>
        <div class="stat-card-label">Active Listings</div>
    </a>
</div>

<!-- Content Grid -->
<div class="grid grid-2">
    <!-- Recent Animals -->
    <div class="card">
        <div class="card-header flex-between">
            <div>
                <h3 class="card-title">Recent Animals</h3>
                <p class="card-description">Your latest animal profiles</p>
            </div>
            <a href="<?= url('dashboard/animals') ?>" class="btn btn-ghost btn-sm">View all &rarr;</a>
        </div>
        <div class="card-body">
            <?php if (!empty($recentAnimals)): ?>
                <?php foreach ($recentAnimals as $animal): ?>
                    <a href="<?= url('dashboard/animals/view.php?id=' . $animal['id']) ?>" class="list-item">
                        <div class="list-item-icon" style="background-color: var(--color-background); font-size: 1.5rem;">
                            <?php if ($animal['primary_photo']): ?>
                                <img src="<?= e($animal['primary_photo']) ?>" alt="" style="width: 100%; height: 100%; object-fit: cover; border-radius: var(--radius);">
                            <?php else: ?>
                                <?= e($animal['species_icon'] ?? '&#x1F43E;') ?>
                            <?php endif; ?>
                        </div>
                        <div class="list-item-content">
                            <div class="list-item-title"><?= e($animal['name']) ?></div>
                            <div class="list-item-subtitle">
                                <?= e($animal['species_name'] ?? 'Unknown species') ?>
                                <?php if ($animal['breed_name']): ?>
                                    - <?= e($animal['breed_name']) ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <span class="badge <?= getStatusClass($animal['status']) ?>">
                            <?= e($animal['status']) ?>
                        </span>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">&#x1F43E;</div>
                    <h3>No animals yet</h3>
                    <p>Start building your animal profiles by adding your first pet or livestock.</p>
                    <a href="<?= url('dashboard/animals/add.php') ?>" class="btn btn-primary btn-sm">
                        + Add your first animal
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Upcoming Alerts -->
    <div class="card">
        <div class="card-header flex-between">
            <div>
                <h3 class="card-title">Upcoming Alerts</h3>
                <p class="card-description">Tasks and reminders</p>
            </div>
            <a href="<?= url('dashboard/alerts') ?>" class="btn btn-ghost btn-sm">View all &rarr;</a>
        </div>
        <div class="card-body">
            <?php if (!empty($upcomingAlerts)): ?>
                <?php foreach ($upcomingAlerts as $alert): ?>
                    <div class="list-item">
                        <div class="list-item-icon <?= getPriorityClass($alert['priority']) ?>" style="font-size: 1rem;">
                            &#x1F4C5;
                        </div>
                        <div class="list-item-content">
                            <div class="list-item-title"><?= e($alert['title']) ?></div>
                            <div class="list-item-subtitle">
                                <?php if ($alert['animal_name']): ?>
                                    <?= e($alert['animal_name']) ?> &bull;
                                <?php endif; ?>
                                <?= formatDate($alert['due_date']) ?>
                            </div>
                        </div>
                        <span class="badge <?= getPriorityClass($alert['priority']) ?>">
                            <?= e($alert['priority']) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">&#x1F514;</div>
                    <h3>No upcoming alerts</h3>
                    <p>Create alerts to never miss important tasks for your animals.</p>
                    <a href="<?= url('dashboard/alerts/add.php') ?>" class="btn btn-primary btn-sm">
                        + Create alert
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card mt-4">
    <div class="card-header">
        <h3 class="card-title">Quick Actions</h3>
        <p class="card-description">Common tasks you can do right now</p>
    </div>
    <div class="card-body">
        <div class="grid" style="grid-template-columns: repeat(4, 1fr);">
            <a href="<?= url('dashboard/animals/add.php') ?>" class="btn btn-outline" style="padding: 1rem; height: auto; flex-direction: column; gap: 0.5rem;">
                <span style="font-size: 1.5rem;">&#x1F43E;</span>
                <span>Add Animal</span>
            </a>
            <a href="<?= url('dashboard/health/add.php') ?>" class="btn btn-outline" style="padding: 1rem; height: auto; flex-direction: column; gap: 0.5rem;">
                <span style="font-size: 1.5rem;">&#x2764;</span>
                <span>Log Health Record</span>
            </a>
            <a href="<?= url('dashboard/marketplace/add.php') ?>" class="btn btn-outline" style="padding: 1rem; height: auto; flex-direction: column; gap: 0.5rem;">
                <span style="font-size: 1.5rem;">&#x1F6D2;</span>
                <span>Create Listing</span>
            </a>
            <a href="<?= url('dashboard/community/post.php') ?>" class="btn btn-outline" style="padding: 1rem; height: auto; flex-direction: column; gap: 0.5rem;">
                <span style="font-size: 1.5rem;">&#x1F4DD;</span>
                <span>Share Post</span>
            </a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/dashboard_footer.php'; ?>
