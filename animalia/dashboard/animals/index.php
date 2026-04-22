<?php
/**
 * HerdLink - Animals List
 */

require_once __DIR__ . '/../../config/config.php';

$pageTitle = 'My Animals - ' . SITE_NAME;
$pageHeading = 'My Animals';
$currentPage = 'animals';

require_once __DIR__ . '/../../includes/dashboard_header.php';

$userId = getCurrentUserId();

// Get filters
$search = get('search', '');
$speciesFilter = get('species', '');
$statusFilter = get('status', '');

// Build query
$sql = "SELECT a.*, s.name as species_name, s.icon as species_icon, 
               b.name as breed_name, f.name as farm_name,
               (SELECT url FROM animal_photos WHERE animal_id = a.id AND is_primary = 1 LIMIT 1) as primary_photo
        FROM animals a
        LEFT JOIN species s ON a.species_id = s.id
        LEFT JOIN breeds b ON a.breed_id = b.id
        LEFT JOIN farms f ON a.farm_id = f.id
        WHERE a.owner_id = ?";

$params = [$userId];

if ($search) {
    $sql .= " AND (a.name LIKE ? OR a.tag_number LIKE ?)";
    $params[] = "%{$search}%";
    $params[] = "%{$search}%";
}

if ($speciesFilter) {
    $sql .= " AND a.species_id = ?";
    $params[] = $speciesFilter;
}

if ($statusFilter) {
    $sql .= " AND a.status = ?";
    $params[] = $statusFilter;
}

$sql .= " ORDER BY a.created_at DESC";

$animals = fetchAll($sql, $params);
$species = getSpecies();
?>

<div class="page-header">
    <div>
        <h1 class="page-title">My Animals</h1>
        <p class="page-description">Manage your pets and livestock</p>
    </div>
    <div class="page-actions">
        <a href="<?= url('dashboard/animals/add.php') ?>" class="btn btn-primary">
            + Add Animal
        </a>
    </div>
</div>

<!-- Filters -->
<div class="filters">
    <form method="GET" class="search-box">
        <span class="search-box-icon">&#x1F50D;</span>
        <input 
            type="text" 
            name="search" 
            class="form-input" 
            placeholder="Search animals..." 
            value="<?= e($search) ?>"
            id="searchInput"
        >
    </form>
    
    <div class="filter-buttons">
        <a href="<?= url('dashboard/animals') ?>" class="btn btn-outline btn-sm <?= !$speciesFilter && !$statusFilter ? 'active' : '' ?>">
            All
        </a>
        <a href="<?= url('dashboard/animals?status=active') ?>" class="btn btn-outline btn-sm <?= $statusFilter === 'active' ? 'active' : '' ?>">
            Active
        </a>
        <a href="<?= url('dashboard/animals?status=sold') ?>" class="btn btn-outline btn-sm <?= $statusFilter === 'sold' ? 'active' : '' ?>">
            Sold
        </a>
    </div>
</div>

<!-- Species Quick Filter -->
<?php if (!empty($species)): ?>
<div class="mb-4" style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
    <?php foreach (array_slice($species, 0, 8) as $s): ?>
        <a href="<?= url('dashboard/animals?species=' . $s['id']) ?>" 
           class="btn btn-ghost btn-sm <?= $speciesFilter == $s['id'] ? 'active' : '' ?>"
           style="border-radius: var(--radius-full);">
            <?= e($s['icon']) ?> <?= e($s['name']) ?>
        </a>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Animals Grid -->
<?php if (!empty($animals)): ?>
    <div class="animal-grid">
        <?php foreach ($animals as $animal): ?>
            <a href="<?= url('dashboard/animals/view.php?id=' . $animal['id']) ?>" class="card card-clickable animal-card">
                <div class="animal-card-image">
                    <?php if ($animal['primary_photo']): ?>
                        <img src="<?= e($animal['primary_photo']) ?>" alt="<?= e($animal['name']) ?>">
                    <?php else: ?>
                        <span class="placeholder"><?= e($animal['species_icon'] ?? '&#x1F43E;') ?></span>
                    <?php endif; ?>
                    
                    <?php if ($animal['is_for_sale']): ?>
                        <span class="animal-card-badge badge badge-primary">For Sale</span>
                    <?php endif; ?>
                </div>
                <div class="animal-card-body">
                    <div class="flex-between">
                        <div>
                            <h3 class="animal-card-name"><?= e($animal['name']) ?></h3>
                            <p class="animal-card-species">
                                <?= e($animal['species_name'] ?? 'Unknown') ?>
                                <?php if ($animal['breed_name']): ?>
                                    - <?= e($animal['breed_name']) ?>
                                <?php endif; ?>
                            </p>
                        </div>
                        <span class="badge <?= getStatusClass($animal['status']) ?>">
                            <?= e($animal['status']) ?>
                        </span>
                    </div>
                    <?php if ($animal['farm_name']): ?>
                        <p class="text-sm text-muted mt-2"><?= e($animal['farm_name']) ?></p>
                    <?php endif; ?>
                    <?php if ($animal['is_for_sale'] && $animal['sale_price']): ?>
                        <p class="animal-card-price"><?= formatCurrency($animal['sale_price']) ?></p>
                    <?php endif; ?>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="card">
        <div class="card-body">
            <div class="empty-state">
                <div class="empty-state-icon">&#x1F43E;</div>
                <h3>No animals yet</h3>
                <p>Start building your animal profiles by adding your first pet or livestock.</p>
                <a href="<?= url('dashboard/animals/add.php') ?>" class="btn btn-primary">
                    + Add your first animal
                </a>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/dashboard_footer.php'; ?>
