<?php
/**
 * HerdLink - Edit Animal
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
    "SELECT * FROM animals WHERE id = ? AND owner_id = ?",
    [$animalId, $userId]
);

if (!$animal) {
    flash('error', 'Animal not found or access denied.');
    redirect(url('dashboard/animals'));
}

$species = getSpecies();
$farms = getUserFarms($userId);
$breeds = $animal['species_id'] ? getBreedsBySpecies($animal['species_id']) : [];

$pageTitle = 'Edit ' . $animal['name'] . ' - ' . SITE_NAME;
$pageHeading = 'Edit Animal';
$currentPage = 'animals';

$error = '';

// Handle form submission
if (isPost()) {
    $name = trim(post('name', ''));
    $speciesId = post('species_id', '') ?: null;
    $breedId = post('breed_id', '') ?: null;
    $farmId = post('farm_id', '') ?: null;
    $gender = post('gender', 'unknown');
    $dateOfBirth = post('date_of_birth', '') ?: null;
    $tagNumber = trim(post('tag_number', ''));
    $microchipId = trim(post('microchip_id', ''));
    $weight = post('weight', '') ?: null;
    $color = trim(post('color', ''));
    $description = trim(post('description', ''));
    $status = post('status', 'active');
    $isForSale = post('is_for_sale') === 'on';
    $salePrice = post('sale_price', '') ?: null;
    
    if (empty($name)) {
        $error = 'Please enter the animal\'s name.';
    } else {
        try {
            $updateData = [
                'name' => $name,
                'species_id' => $speciesId,
                'breed_id' => $breedId,
                'farm_id' => $farmId,
                'gender' => $gender,
                'date_of_birth' => $dateOfBirth,
                'tag_number' => $tagNumber,
                'microchip_id' => $microchipId,
                'weight' => $weight,
                'color' => $color,
                'description' => $description,
                'status' => $status,
                'is_for_sale' => $isForSale ? 1 : 0,
                'sale_price' => $salePrice
            ];
            
            // Handle image upload
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $result = uploadFile($_FILES['photo'], 'animals');
                if ($result['success']) {
                    // Set existing primary photos to non-primary
                    update('animal_photos', ['is_primary' => 0], 'animal_id = :animal_id', ['animal_id' => $animalId]);
                    
                    insert('animal_photos', [
                        'animal_id' => $animalId,
                        'url' => $result['url'],
                        'is_primary' => 1
                    ]);
                }
            }
            
            update('animals', $updateData, 'id = :id AND owner_id = :owner_id', ['id' => $animalId, 'owner_id' => $userId]);
            
            flash('success', 'Animal updated successfully!');
            redirect(url('dashboard/animals/view.php?id=' . $animalId));
            
        } catch (Exception $e) {
            $error = 'Failed to update animal: ' . $e->getMessage();
        }
    }
}

require_once __DIR__ . '/../../includes/dashboard_header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Edit <?= e($animal['name']) ?></h1>
        <p class="page-description">Update animal information</p>
    </div>
    <div class="page-actions">
        <a href="<?= url('dashboard/animals/view.php?id=' . $animal['id']) ?>" class="btn btn-outline">Cancel</a>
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
                        <label class="form-label" for="name">Name *</label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            class="form-input" 
                            placeholder="Enter animal's name"
                            value="<?= e(post('name', $animal['name'])) ?>"
                            required
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="species_id">Species</label>
                        <select id="species_id" name="species_id" class="form-select">
                            <option value="">Select species</option>
                            <?php foreach ($species as $s): ?>
                                <option value="<?= $s['id'] ?>" <?= post('species_id', $animal['species_id']) == $s['id'] ? 'selected' : '' ?>>
                                    <?= e($s['icon']) ?> <?= e($s['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="breed_id">Breed</label>
                        <select id="breed_id" name="breed_id" class="form-select">
                            <option value="">Select breed</option>
                            <?php foreach ($breeds as $breed): ?>
                                <option value="<?= $breed['id'] ?>" <?= post('breed_id', $animal['breed_id']) == $breed['id'] ? 'selected' : '' ?>>
                                    <?= e($breed['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="farm_id">Farm</label>
                        <select id="farm_id" name="farm_id" class="form-select">
                            <option value="">Not assigned to a farm</option>
                            <?php foreach ($farms as $farm): ?>
                                <option value="<?= $farm['id'] ?>" <?= post('farm_id', $animal['farm_id']) == $farm['id'] ? 'selected' : '' ?>>
                                    <?= e($farm['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="gender">Gender</label>
                        <select id="gender" name="gender" class="form-select">
                            <?php $currentGender = post('gender', $animal['gender']); ?>
                            <option value="unknown" <?= $currentGender === 'unknown' ? 'selected' : '' ?>>Unknown</option>
                            <option value="male" <?= $currentGender === 'male' ? 'selected' : '' ?>>Male</option>
                            <option value="female" <?= $currentGender === 'female' ? 'selected' : '' ?>>Female</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="date_of_birth">Date of Birth</label>
                        <input 
                            type="date" 
                            id="date_of_birth" 
                            name="date_of_birth" 
                            class="form-input"
                            value="<?= e(post('date_of_birth', $animal['date_of_birth'])) ?>"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="status">Status</label>
                        <select id="status" name="status" class="form-select">
                            <?php 
                            $statuses = ['active', 'sold', 'deceased', 'lost', 'transferred'];
                            $currentStatus = post('status', $animal['status']);
                            foreach ($statuses as $s): ?>
                                <option value="<?= $s ?>" <?= $currentStatus === $s ? 'selected' : '' ?>>
                                    <?= ucfirst($s) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <!-- Right Column -->
                <div>
                    <h4 class="mb-3">Details</h4>
                    
                    <div class="form-group">
                        <label class="form-label" for="tag_number">Tag/ID Number</label>
                        <input 
                            type="text" 
                            id="tag_number" 
                            name="tag_number" 
                            class="form-input" 
                            placeholder="e.g., COW-001"
                            value="<?= e(post('tag_number', $animal['tag_number'])) ?>"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="microchip_id">Microchip ID</label>
                        <input 
                            type="text" 
                            id="microchip_id" 
                            name="microchip_id" 
                            class="form-input" 
                            placeholder="Enter microchip number"
                            value="<?= e(post('microchip_id', $animal['microchip_id'])) ?>"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="weight">Weight (kg)</label>
                        <input 
                            type="number" 
                            id="weight" 
                            name="weight" 
                            class="form-input" 
                            placeholder="0.00"
                            step="0.01"
                            value="<?= e(post('weight', $animal['weight'])) ?>"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="color">Color/Markings</label>
                        <input 
                            type="text" 
                            id="color" 
                            name="color" 
                            class="form-input" 
                            placeholder="e.g., Black with white spots"
                            value="<?= e(post('color', $animal['color'])) ?>"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="description">Description</label>
                        <textarea 
                            id="description" 
                            name="description" 
                            class="form-textarea" 
                            placeholder="Add any notes about this animal..."
                        ><?= e(post('description', $animal['description'])) ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="photo">Add New Photo</label>
                        <input 
                            type="file" 
                            id="photo" 
                            name="photo" 
                            class="form-input"
                            accept="image/*"
                        >
                        <small class="text-muted">Upload a new photo to set as primary</small>
                    </div>
                </div>
            </div>
            
            <!-- Sale Information -->
            <hr style="margin: 2rem 0; border: 0; border-top: 1px solid var(--color-border);">
            
            <h4 class="mb-3">Sale Information</h4>
            
            <div class="form-group">
                <label class="form-checkbox">
                    <input type="checkbox" name="is_for_sale" <?= post('is_for_sale', $animal['is_for_sale']) ? 'checked' : '' ?>>
                    <span>This animal is for sale</span>
                </label>
            </div>
            
            <div class="form-group" style="max-width: 300px;">
                <label class="form-label" for="sale_price">Sale Price ($)</label>
                <input 
                    type="number" 
                    id="sale_price" 
                    name="sale_price" 
                    class="form-input" 
                    placeholder="0.00"
                    step="0.01"
                    value="<?= e(post('sale_price', $animal['sale_price'])) ?>"
                >
            </div>
            
            <hr style="margin: 2rem 0; border: 0; border-top: 1px solid var(--color-border);">
            
            <div class="flex gap-3">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="<?= url('dashboard/animals/view.php?id=' . $animal['id']) ?>" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
// Load breeds when species changes
document.getElementById('species_id').addEventListener('change', function() {
    const speciesId = this.value;
    const breedSelect = document.getElementById('breed_id');
    
    breedSelect.innerHTML = '<option value="">Loading...</option>';
    
    if (!speciesId) {
        breedSelect.innerHTML = '<option value="">Select breed (choose species first)</option>';
        return;
    }
    
    fetch('<?= url('api/breeds.php') ?>?species_id=' + speciesId)
        .then(response => response.json())
        .then(breeds => {
            breedSelect.innerHTML = '<option value="">Select breed</option>';
            breeds.forEach(breed => {
                breedSelect.innerHTML += `<option value="${breed.id}">${breed.name}</option>`;
            });
        })
        .catch(error => {
            breedSelect.innerHTML = '<option value="">Error loading breeds</option>';
        });
});
</script>

<?php require_once __DIR__ . '/../../includes/dashboard_footer.php'; ?>
