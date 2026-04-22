<?php
/**
 * HerdLink - Marketplace
 */

require_once __DIR__ . '/../../config/config.php';

$pageTitle = 'Marketplace - ' . SITE_NAME;
$pageHeading = 'Marketplace';
$currentPage = 'marketplace';

require_once __DIR__ . '/../../includes/dashboard_header.php';

$userId = getCurrentUserId();

// Get filters
$search = get('search', '');
$type = get('type', '');
$myListings = get('my_listings', '');

// Build query
$sql = "SELECT ml.*, u.full_name as seller_name, u.location as seller_location
        FROM marketplace_listings ml
        JOIN users u ON ml.seller_id = u.id
        WHERE ml.status = 'active'";

$params = [];

if ($myListings) {
    $sql = str_replace("WHERE ml.status = 'active'", "WHERE ml.seller_id = ?", $sql);
    $params[] = $userId;
} else {
    if ($search) {
        $sql .= " AND (ml.title LIKE ? OR ml.description LIKE ?)";
        $params[] = "%{$search}%";
        $params[] = "%{$search}%";
    }
    
    if ($type) {
        $sql .= " AND ml.listing_type = ?";
        $params[] = $type;
    }
}

$sql .= " ORDER BY ml.created_at DESC";

$listings = fetchAll($sql, $params);
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Marketplace</h1>
        <p class="page-description">Buy and sell animals, equipment, and services</p>
    </div>
    <div class="page-actions">
        <a href="<?= url('dashboard/marketplace?my_listings=1') ?>" class="btn btn-outline <?= $myListings ? 'active' : '' ?>">
            My Listings
        </a>
        <a href="<?= url('dashboard/marketplace/add.php') ?>" class="btn btn-primary">
            + Create Listing
        </a>
    </div>
</div>

<!-- Filters -->
<div class="filters mb-4">
    <form method="GET" class="search-box">
        <span class="search-box-icon">&#x1F50D;</span>
        <input 
            type="text" 
            name="search" 
            class="form-input" 
            placeholder="Search listings..." 
            value="<?= e($search) ?>"
        >
    </form>
    
    <div class="filter-buttons">
        <a href="<?= url('dashboard/marketplace') ?>" class="btn btn-outline btn-sm <?= !$type && !$myListings ? 'active' : '' ?>">
            All
        </a>
        <a href="<?= url('dashboard/marketplace?type=animal') ?>" class="btn btn-outline btn-sm <?= $type === 'animal' ? 'active' : '' ?>">
            Animals
        </a>
        <a href="<?= url('dashboard/marketplace?type=equipment') ?>" class="btn btn-outline btn-sm <?= $type === 'equipment' ? 'active' : '' ?>">
            Equipment
        </a>
        <a href="<?= url('dashboard/marketplace?type=service') ?>" class="btn btn-outline btn-sm <?= $type === 'service' ? 'active' : '' ?>">
            Services
        </a>
    </div>
</div>

<?php if (!empty($listings)): ?>
    <div class="grid" style="grid-template-columns: repeat(3, 1fr);">
        <?php foreach ($listings as $listing): ?>
            <a href="<?= url('dashboard/marketplace/view.php?id=' . $listing['id']) ?>" class="card card-clickable">
                <div style="height: 180px; background-color: var(--color-background); display: flex; align-items: center; justify-content: center; overflow: hidden;">
                    <?php 
                        $images = json_decode($listing['images'] ?? '[]', true);
                        if (!empty($images)): 
                    ?>
                        <img src="<?= e($images[0]) ?>" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                    <?php else: ?>
                        <span style="font-size: 3rem; color: var(--color-text-light);">&#x1F6D2;</span>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <div class="flex-between mb-2">
                        <span class="badge badge-secondary"><?= e(ucfirst($listing['listing_type'])) ?></span>
                        <?php if ($listing['featured']): ?>
                            <span class="badge badge-warning">Featured</span>
                        <?php endif; ?>
                    </div>
                    <h3 class="card-title"><?= e($listing['title']) ?></h3>
                    <?php if ($listing['price']): ?>
                        <p style="font-size: 1.25rem; font-weight: 700; color: var(--color-primary); margin: 0.5rem 0;">
                            <?= formatCurrency($listing['price']) ?>
                            <?php if ($listing['price_negotiable']): ?>
                                <span class="text-sm text-muted">(Negotiable)</span>
                            <?php endif; ?>
                        </p>
                    <?php endif; ?>
                    <p class="text-sm text-muted mt-2">
                        <?= e($listing['seller_name'] ?? 'Unknown seller') ?>
                        <?php if ($listing['city']): ?>
                            &bull; <?= e($listing['city']) ?>
                        <?php endif; ?>
                    </p>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="card">
        <div class="card-body">
            <div class="empty-state">
                <div class="empty-state-icon">&#x1F6D2;</div>
                <h3>No listings found</h3>
                <p><?= $myListings ? 'You haven\'t created any listings yet.' : 'No listings match your criteria.' ?></p>
                <a href="<?= url('dashboard/marketplace/add.php') ?>" class="btn btn-primary">
                    + Create listing
                </a>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/dashboard_footer.php'; ?>
