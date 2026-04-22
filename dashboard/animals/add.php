<?php
/**
 * HerdLink - Add Animal
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

requireLogin();

$userId = getCurrentUserId();
$species = getSpecies();
$farms = getUserFarms($userId);
$error = '';
$preselectedFarmId = get('farm_id', '');

// Handle form submission BEFORE any output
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
    $isForSale = post('is_for_sale') === 'on';
    $salePrice = post('sale_price', '') ?: null;
    
    if (empty($name)) {
        $error = 'Please enter the animal\'s name.';
    } else {
        try {
            $animalId = insert('animals', [
                'owner_id' => $userId,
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
                'is_for_sale' => $isForSale ? 1 : 0,
                'sale_price' => $salePrice,
                'status' => 'active'
            ]);
            
            // Handle image upload
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $result = uploadFile($_FILES['photo'], 'animals');
                if ($result['success']) {
                    insert('animal_photos', [
                        'animal_id' => $animalId,
                        'url' => $result['url'],
                        'is_primary' => 1
                    ]);
                }
            }
            
            flash('success', 'Animal added successfully!');
            redirect(url('dashboard/animals/view.php?id=' . $animalId));
            
        } catch (Exception $e) {
            $error = 'Failed to add animal: ' . $e->getMessage();
        }
    }
}

// Now include the header after all redirects are done
$pageTitle = 'Add Animal - ' . SITE_NAME;
$pageHeading = 'Add Animal';
$currentPage = 'animals';
require_once __DIR__ . '/../../includes/dashboard_header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Add New Animal</h1>
        <p class="page-description">Register a new pet or livestock</p>
    </div>
    <div class="page-actions">
        <a href="<?= url('dashboard/animals') ?>" class="btn btn-outline">Cancel</a>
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
                            value="<?= e(post('name', '')) ?>"
                            required
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="species_id">Species</label>
                        <select id="species_id" name="species_id" class="form-select">
                            <option value="">Select species</option>
                            <?php foreach ($species as $s): ?>
                                <option value="<?= $s['id'] ?>" <?= post('species_id') == $s['id'] ? 'selected' : '' ?>>
                                    <?= e($s['icon']) ?> <?= e($s['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="breed_id">Breed</label>
                        <select id="breed_id" name="breed_id" class="form-select">
                            <option value="">Select breed (choose species first)</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="farm_id">Farm</label>
                        <select id="farm_id" name="farm_id" class="form-select">
                            <option value="">Not assigned to a farm</option>
                            <?php foreach ($farms as $farm): ?>
                                <?php $selectedFarm = post('farm_id', $preselectedFarmId); ?>
                                <option value="<?= $farm['id'] ?>" <?= $selectedFarm == $farm['id'] ? 'selected' : '' ?>>
                                    <?= e($farm['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="gender">Gender</label>
                        <select id="gender" name="gender" class="form-select">
                            <option value="unknown" <?= post('gender') === 'unknown' ? 'selected' : '' ?>>Unknown</option>
                            <option value="male" <?= post('gender') === 'male' ? 'selected' : '' ?>>Male</option>
                            <option value="female" <?= post('gender') === 'female' ? 'selected' : '' ?>>Female</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="date_of_birth">Date of Birth</label>
                        <input 
                            type="date" 
                            id="date_of_birth" 
                            name="date_of_birth" 
                            class="form-input"
                            value="<?= e(post('date_of_birth', '')) ?>"
                        >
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
                            value="<?= e(post('tag_number', '')) ?>"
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
                            value="<?= e(post('microchip_id', '')) ?>"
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
                            value="<?= e(post('weight', '')) ?>"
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
                            value="<?= e(post('color', '')) ?>"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="description">Description</label>
                        <textarea 
                            id="description" 
                            name="description" 
                            class="form-textarea" 
                            placeholder="Add any notes about this animal..."
                        ><?= e(post('description', '')) ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="photo">Photo</label>
                        <input 
                            type="file" 
                            id="photo" 
                            name="photo" 
                            class="form-input"
                            accept="image/*"
                            data-preview="photoPreview"
                        >
                        <img id="photoPreview" src="" alt="Preview" style="display: none; max-width: 200px; margin-top: 0.5rem; border-radius: var(--radius);">
                    </div>
                </div>
            </div>
            
            <!-- Sale Information -->
            <hr style="margin: 2rem 0; border: 0; border-top: 1px solid var(--color-border);">
            
            <h4 class="mb-3">Sale Information</h4>
            
            <div class="form-group">
                <label class="form-checkbox">
                    <input type="checkbox" name="is_for_sale" <?= post('is_for_sale') === 'on' ? 'checked' : '' ?>>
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
                    value="<?= e(post('sale_price', '')) ?>"
                >
            </div>
            
            <hr style="margin: 2rem 0; border: 0; border-top: 1px solid var(--color-border);">
            
            <div class="flex gap-3">
                <button type="submit" class="btn btn-primary">Add Animal</button>
                <a href="<?= url('dashboard/animals') ?>" class="btn btn-outline">Cancel</a>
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
