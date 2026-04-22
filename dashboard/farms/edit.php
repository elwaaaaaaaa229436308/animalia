<?php
/**
 * HerdLink - Edit Farm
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
    "SELECT * FROM farms WHERE id = ? AND owner_id = ?",
    [$farmId, $userId]
);

if (!$farm) {
    flash('error', 'Farm not found or access denied.');
    redirect(url('dashboard/farms'));
}

$pageTitle = 'Edit ' . $farm['name'] . ' - ' . SITE_NAME;
$pageHeading = 'Edit Farm';
$currentPage = 'farms';

$error = '';

// Handle form submission
if (isPost()) {
    $name = trim(post('name', ''));
    $farmType = post('farm_type', '') ?: null;
    $description = trim(post('description', ''));
    $address = trim(post('address', ''));
    $city = trim(post('city', ''));
    $state = trim(post('state', ''));
    $country = trim(post('country', ''));
    $postalCode = trim(post('postal_code', ''));
    $sizeAcres = post('size_acres', '') ?: null;
    $establishedDate = post('established_date', '') ?: null;
    
    if (empty($name)) {
        $error = 'Please enter the farm name.';
    } else {
        try {
            $updateData = [
                'name' => $name,
                'farm_type' => $farmType,
                'description' => $description,
                'address' => $address,
                'city' => $city,
                'state' => $state,
                'country' => $country,
                'postal_code' => $postalCode,
                'size_acres' => $sizeAcres,
                'established_date' => $establishedDate
            ];
            
            // Handle cover image upload
            if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
                $result = uploadFile($_FILES['cover_image'], 'farms');
                if ($result['success']) {
                    $updateData['cover_image'] = $result['url'];
                }
            }
            
            update('farms', $updateData, 'id = :id AND owner_id = :owner_id', ['id' => $farmId, 'owner_id' => $userId]);
            
            flash('success', 'Farm updated successfully!');
            redirect(url('dashboard/farms/view.php?id=' . $farmId));
            
        } catch (Exception $e) {
            $error = 'Failed to update farm: ' . $e->getMessage();
        }
    }
}

require_once __DIR__ . '/../../includes/dashboard_header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Edit Farm</h1>
        <p class="page-description">Update farm details</p>
    </div>
    <div class="page-actions">
        <a href="<?= url('dashboard/farms/view.php?id=' . $farm['id']) ?>" class="btn btn-outline">Cancel</a>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <div class="grid grid-2">
                <!-- Left Column -->
                <div>
                    <h4 class="mb-3">Basic Information</h4>
                    
                    <div class="form-group">
                        <label class="form-label" for="name">Farm Name *</label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            class="form-input" 
                            placeholder="Enter farm name"
                            value="<?= e(post('name', $farm['name'])) ?>"
                            required
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="farm_type">Farm Type</label>
                        <select id="farm_type" name="farm_type" class="form-select">
                            <option value="">Select type</option>
                            <?php 
                            $types = ['dairy', 'poultry', 'livestock', 'mixed', 'aquaculture', 'apiary', 'other'];
                            $currentType = post('farm_type', $farm['farm_type']);
                            foreach ($types as $type): ?>
                                <option value="<?= $type ?>" <?= $currentType === $type ? 'selected' : '' ?>>
                                    <?= ucfirst($type) ?><?= $type !== 'other' ? ' Farm' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="description">Description</label>
                        <textarea 
                            id="description" 
                            name="description" 
                            class="form-textarea" 
                            placeholder="Describe your farm..."
                            rows="4"
                        ><?= e(post('description', $farm['description'])) ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="size_acres">Size (acres)</label>
                        <input 
                            type="number" 
                            id="size_acres" 
                            name="size_acres" 
                            class="form-input" 
                            placeholder="0.00"
                            step="0.01"
                            value="<?= e(post('size_acres', $farm['size_acres'])) ?>"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="established_date">Established Date</label>
                        <input 
                            type="date" 
                            id="established_date" 
                            name="established_date" 
                            class="form-input"
                            value="<?= e(post('established_date', $farm['established_date'])) ?>"
                        >
                    </div>
                </div>
                
                <!-- Right Column -->
                <div>
                    <h4 class="mb-3">Location</h4>
                    
                    <div class="form-group">
                        <label class="form-label" for="address">Street Address</label>
                        <input 
                            type="text" 
                            id="address" 
                            name="address" 
                            class="form-input" 
                            placeholder="Enter street address"
                            value="<?= e(post('address', $farm['address'])) ?>"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="city">City</label>
                        <input 
                            type="text" 
                            id="city" 
                            name="city" 
                            class="form-input" 
                            placeholder="Enter city"
                            value="<?= e(post('city', $farm['city'])) ?>"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="state">State/Province</label>
                        <input 
                            type="text" 
                            id="state" 
                            name="state" 
                            class="form-input" 
                            placeholder="Enter state or province"
                            value="<?= e(post('state', $farm['state'])) ?>"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="country">Country</label>
                        <input 
                            type="text" 
                            id="country" 
                            name="country" 
                            class="form-input" 
                            placeholder="Enter country"
                            value="<?= e(post('country', $farm['country'])) ?>"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="postal_code">Postal Code</label>
                        <input 
                            type="text" 
                            id="postal_code" 
                            name="postal_code" 
                            class="form-input" 
                            placeholder="Enter postal code"
                            value="<?= e(post('postal_code', $farm['postal_code'])) ?>"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="cover_image">Cover Image</label>
                        <?php if ($farm['cover_image']): ?>
                            <div class="mb-2">
                                <img src="<?= e($farm['cover_image']) ?>" alt="Current cover" style="max-width: 200px; border-radius: var(--radius);">
                            </div>
                        <?php endif; ?>
                        <input 
                            type="file" 
                            id="cover_image" 
                            name="cover_image" 
                            class="form-input"
                            accept="image/*"
                        >
                        <small class="text-muted">Leave empty to keep current image</small>
                    </div>
                </div>
            </div>
            
            <hr style="margin: 2rem 0; border: 0; border-top: 1px solid var(--color-border);">
            
            <div class="flex gap-3">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="<?= url('dashboard/farms/view.php?id=' . $farm['id']) ?>" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<!-- Delete Farm -->
<div class="card mt-4" style="border-color: #ef4444;">
    <div class="card-header" style="background: #fef2f2;">
        <h3 class="card-title" style="color: #dc2626;">Danger Zone</h3>
    </div>
    <div class="card-body">
        <p class="mb-3">Deleting this farm will remove it permanently. Animals assigned to this farm will not be deleted, but they will no longer be assigned to any farm.</p>
        <form method="POST" action="<?= url('dashboard/farms/delete.php') ?>" onsubmit="return confirm('Are you sure you want to delete this farm? This action cannot be undone.');">
            <input type="hidden" name="id" value="<?= $farm['id'] ?>">
            <button type="submit" class="btn" style="background: #dc2626; color: white;">Delete Farm</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/dashboard_footer.php'; ?>
