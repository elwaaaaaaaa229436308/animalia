<?php
/**
 * HerdLink - Edit Alert
 */

require_once __DIR__ . '/../../config/config.php';

$pageTitle = 'Edit Alert - ' . SITE_NAME;
$pageHeading = 'Edit Alert';
$currentPage = 'alerts';

require_once __DIR__ . '/../../includes/dashboard_header.php';

$userId = getCurrentUserId();
$alertId = get('id', 0);
$error = '';
$success = '';

// Get alert
$alert = fetchOne(
    "SELECT * FROM smart_alerts WHERE id = ? AND user_id = ?",
    [$alertId, $userId]
);

if (!$alert) {
    flash('error', 'Alert not found.');
    redirect(url('dashboard/alerts'));
}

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
        $updated = update('smart_alerts', [
            'title' => $title,
            'description' => $description,
            'alert_type' => $alert_type,
            'animal_id' => $animal_id ?: null,
            'due_date' => $due_date,
            'priority' => $priority,
            'repeat_interval' => $repeat_interval
        ], 'id = :id AND user_id = :user_id', ['id' => $alertId, 'user_id' => $userId]);
        
        if ($updated) {
            flash('success', 'Alert updated successfully!');
            redirect(url('dashboard/alerts'));
        } else {
            $error = 'Failed to update alert. Please try again.';
        }
    }
}
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Edit Alert</h1>
        <p class="page-description">Update your reminder details</p>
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
        <h3 class="card-title">Edit Alert</h3>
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
                    value="<?= e($alert['title']) ?>"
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
                ><?= e($alert['description']) ?></textarea>
            </div>
            
            <div class="grid grid-2">
                <div class="form-group">
                    <label class="form-label" for="alert_type">Alert Type</label>
                    <select id="alert_type" name="alert_type" class="form-select">
                        <option value="vaccination" <?= $alert['alert_type'] === 'vaccination' ? 'selected' : '' ?>>Vaccination</option>
                        <option value="checkup" <?= $alert['alert_type'] === 'checkup' ? 'selected' : '' ?>>Checkup</option>
                        <option value="medication" <?= $alert['alert_type'] === 'medication' ? 'selected' : '' ?>>Medication</option>
                        <option value="breeding" <?= $alert['alert_type'] === 'breeding' ? 'selected' : '' ?>>Breeding</option>
                        <option value="weight" <?= $alert['alert_type'] === 'weight' ? 'selected' : '' ?>>Weight Check</option>
                        <option value="feeding" <?= $alert['alert_type'] === 'feeding' ? 'selected' : '' ?>>Feeding</option>
                        <option value="custom" <?= $alert['alert_type'] === 'custom' ? 'selected' : '' ?>>Custom</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="animal_id">Animal (Optional)</label>
                    <select id="animal_id" name="animal_id" class="form-select">
                        <option value="">-- Select an animal --</option>
                        <?php foreach ($animals as $animal): ?>
                            <option value="<?= $animal['id'] ?>" <?= (int)$alert['animal_id'] === (int)$animal['id'] ? 'selected' : '' ?>>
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
                        value="<?= e($alert['due_date']) ?>"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="priority">Priority</label>
                    <select id="priority" name="priority" class="form-select">
                        <option value="low" <?= $alert['priority'] === 'low' ? 'selected' : '' ?>>Low</option>
                        <option value="medium" <?= $alert['priority'] === 'medium' ? 'selected' : '' ?>>Medium</option>
                        <option value="high" <?= $alert['priority'] === 'high' ? 'selected' : '' ?>>High</option>
                        <option value="urgent" <?= $alert['priority'] === 'urgent' ? 'selected' : '' ?>>Urgent</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="repeat_interval">Repeat</label>
                <select id="repeat_interval" name="repeat_interval" class="form-select">
                    <option value="none" <?= $alert['repeat_interval'] === 'none' ? 'selected' : '' ?>>Never</option>
                    <option value="daily" <?= $alert['repeat_interval'] === 'daily' ? 'selected' : '' ?>>Daily</option>
                    <option value="weekly" <?= $alert['repeat_interval'] === 'weekly' ? 'selected' : '' ?>>Weekly</option>
                    <option value="monthly" <?= $alert['repeat_interval'] === 'monthly' ? 'selected' : '' ?>>Monthly</option>
                    <option value="yearly" <?= $alert['repeat_interval'] === 'yearly' ? 'selected' : '' ?>>Yearly</option>
                </select>
            </div>
            
            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary">Update Alert</button>
                <a href="<?= url('dashboard/alerts') ?>" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/dashboard_footer.php'; ?>
