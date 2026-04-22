<?php
/**
 * HerdLink - Add Farm
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

requireLogin();

$userId = getCurrentUserId();
$error = '';

// Handle form submission BEFORE any output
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
            $farmId = insert('farms', [
                'owner_id' => $userId,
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
            ]);
            
            // Handle cover image upload
            if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
                $result = uploadFile($_FILES['cover_image'], 'farms');
                if ($result['success']) {
                    update('farms', ['cover_image' => $result['url']], 'id = :id', ['id' => $farmId]);
                }
            }
            
            flash('success', 'Farm added successfully!');
            redirect(url('dashboard/farms/view.php?id=' . $farmId));
            
        } catch (Exception $e) {
            $error = 'Failed to add farm: ' . $e->getMessage();
        }
    }
}

// Now include the header after all redirects are done
$pageTitle = 'Add Farm - ' . SITE_NAME;
$pageHeading = 'Add Farm';
$currentPage = 'farms';
require_once __DIR__ . '/../../includes/dashboard_header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Add New Farm</h1>
        <p class="page-description">Create a new farm or property</p>
    </div>
    <div class="page-actions">
        <a href="<?= url('dashboard/farms') ?>" class="btn btn-outline">Cancel</a>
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
                            value="<?= e(post('name', '')) ?>"
                            required
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="farm_type">Farm Type</label>
                        <select id="farm_type" name="farm_type" class="form-select">
                            <option value="">Select type</option>
                            <option value="dairy" <?= post('farm_type') === 'dairy' ? 'selected' : '' ?>>Dairy Farm</option>
                            <option value="poultry" <?= post('farm_type') === 'poultry' ? 'selected' : '' ?>>Poultry Farm</option>
                            <option value="livestock" <?= post('farm_type') === 'livestock' ? 'selected' : '' ?>>Livestock Farm</option>
                            <option value="mixed" <?= post('farm_type') === 'mixed' ? 'selected' : '' ?>>Mixed Farm</option>
                            <option value="aquaculture" <?= post('farm_type') === 'aquaculture' ? 'selected' : '' ?>>Aquaculture</option>
                            <option value="apiary" <?= post('farm_type') === 'apiary' ? 'selected' : '' ?>>Apiary (Bee Farm)</option>
                            <option value="other" <?= post('farm_type') === 'other' ? 'selected' : '' ?>>Other</option>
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
                        ><?= e(post('description', '')) ?></textarea>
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
                            value="<?= e(post('size_acres', '')) ?>"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="established_date">Established Date</label>
                        <input 
                            type="date" 
                            id="established_date" 
                            name="established_date" 
                            class="form-input"
                            value="<?= e(post('established_date', '')) ?>"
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
                            value="<?= e(post('address', '')) ?>"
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
                            value="<?= e(post('city', '')) ?>"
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
                            value="<?= e(post('state', '')) ?>"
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
                            value="<?= e(post('country', '')) ?>"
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
                            value="<?= e(post('postal_code', '')) ?>"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="cover_image">Cover Image</label>
                        <input 
                            type="file" 
                            id="cover_image" 
                            name="cover_image" 
                            class="form-input"
                            accept="image/*"
                            data-preview="coverPreview"
                        >
                        <img id="coverPreview" src="" alt="Preview" style="display: none; max-width: 200px; margin-top: 0.5rem; border-radius: var(--radius);">
                    </div>
                </div>
            </div>
            
            <hr style="margin: 2rem 0; border: 0; border-top: 1px solid var(--color-border);">
            
            <div class="flex gap-3">
                <button type="submit" class="btn btn-primary">Add Farm</button>
                <a href="<?= url('dashboard/farms') ?>" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/dashboard_footer.php'; ?>
