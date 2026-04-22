<?php
/**
 * HerdLink - Create Alert
 */

require_once __DIR__ . '/../../config/config.php';

$pageTitle = 'Create Alert - ' . SITE_NAME;
$pageHeading = 'Create Alert';
$currentPage = 'alerts';

require_once __DIR__ . '/../../includes/dashboard_header.php';

$userId = getCurrentUserId();
$error = '';
$success = '';

// Get user's animals for dropdown
$animals = getUserAnimals($userId);

// Handle form submission BEFORE any output
if (isPost()) {
    $title = trim(post('title', ''));
    $description = trim(post('description', ''));
    $alert_type = post('alert_type', 'custom');
    $animal_id = post('animal_id', null);
    $due_date = post('due_date', '');
    $priority = post('priority', 'medium');
    $repeat_interval = post('repeat_interval', 'none');
    
    if (empty($title)) {
        $error = 'Please enter alert title.';
    } elseif (empty($due_date)) {
        $error = 'Please select a due date.';
    } else {
        $alertId = insert('smart_alerts', [
            'user_id' => $userId,
            'animal_id' => $animal_id ?: null,
            'title' => $title,
            'description' => $description,
            'alert_type' => $alert_type,
            'due_date' => $due_date,
            'priority' => $priority,
            'repeat_interval' => $repeat_interval,
            'is_active' => 1,
            'is_completed' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        if ($alertId) {
            flash('success', 'Alert created successfully!');
            redirect(url('dashboard/alerts'));
        } else {
            $error = 'Failed to create alert. Please try again.';
        }
    }
}
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Create Alert</h1>
        <p class="page-description">Set up a new reminder</p>
    </div>
    <div class="page-actions">
        <a href="<?= url('dashboard/alerts') ?>" class="btn btn-outline">
            Back to Alerts
        </a>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>

<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <h3 class="card-title">New Alert</h3>
    </div>
    <div class="card-body">
        <form method="POST">
            <div class="form-group">
                <label class="form-label" for="title">Alert Title *</label>
                <input 
                    type="text" 
                    id="title" 
                    name="title" 
                    class="form-input"
                    placeholder="e.g., Vaccination for Daisy"
                    value="<?= e(post('title', '')) ?>"
                    required
                >
            </div>
            
            <div class="form-group">
                <label class="form-label" for="description">Description</label>
                <textarea 
                    id="description" 
                    name="description" 
                    class="form-textarea"
                    placeholder="Add any additional notes..."
                    rows="3"
                ><?= e(post('description', '')) ?></textarea>
            </div>
            
            <div class="grid grid-2">
                <div class="form-group">
                    <label class="form-label" for="alert_type">Alert Type</label>
                    <select id="alert_type" name="alert_type" class="form-select">
                        <option value="vaccination" <?= post('alert_type') === 'vaccination' ? 'selected' : '' ?>>Vaccination</option>
                        <option value="checkup" <?= post('alert_type') === 'checkup' ? 'selected' : '' ?>>Checkup</option>
                        <option value="medication" <?= post('alert_type') === 'medication' ? 'selected' : '' ?>>Medication</option>
                        <option value="breeding" <?= post('alert_type') === 'breeding' ? 'selected' : '' ?>>Breeding</option>
                        <option value="weight" <?= post('alert_type') === 'weight' ? 'selected' : '' ?>>Weight Check</option>
                        <option value="feeding" <?= post('alert_type') === 'feeding' ? 'selected' : '' ?>>Feeding</option>
                        <option value="custom" <?= post('alert_type', 'custom') === 'custom' ? 'selected' : '' ?>>Custom</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="animal_id">Animal (Optional)</label>
                    <select id="animal_id" name="animal_id" class="form-select">
                        <option value="">-- Select an animal --</option>
                        <?php foreach ($animals as $animal): ?>
                            <option value="<?= $animal['id'] ?>" <?= (int)post('animal_id') === (int)$animal['id'] ? 'selected' : '' ?>>
                                <?= e($animal['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="grid grid-2">
                <div class="form-group">
                    <label class="form-label" for="due_date">Due Date *</label>
                    <input 
                        type="date" 
                        id="due_date" 
                        name="due_date" 
                        class="form-input"
                        value="<?= e(post('due_date', '')) ?>"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="priority">Priority</label>
                    <select id="priority" name="priority" class="form-select">
                        <option value="low" <?= post('priority') === 'low' ? 'selected' : '' ?>>Low</option>
                        <option value="medium" <?= post('priority', 'medium') === 'medium' ? 'selected' : '' ?>>Medium</option>
                        <option value="high" <?= post('priority') === 'high' ? 'selected' : '' ?>>High</option>
                        <option value="urgent" <?= post('priority') === 'urgent' ? 'selected' : '' ?>>Urgent</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="repeat_interval">Repeat</label>
                <select id="repeat_interval" name="repeat_interval" class="form-select">
                    <option value="none" <?= post('repeat_interval', 'none') === 'none' ? 'selected' : '' ?>>Never</option>
                    <option value="daily" <?= post('repeat_interval') === 'daily' ? 'selected' : '' ?>>Daily</option>
                    <option value="weekly" <?= post('repeat_interval') === 'weekly' ? 'selected' : '' ?>>Weekly</option>
                    <option value="monthly" <?= post('repeat_interval') === 'monthly' ? 'selected' : '' ?>>Monthly</option>
                    <option value="yearly" <?= post('repeat_interval') === 'yearly' ? 'selected' : '' ?>>Yearly</option>
                </select>
            </div>
            
            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary">Create Alert</button>
                <a href="<?= url('dashboard/alerts') ?>" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/dashboard_footer.php'; ?>
