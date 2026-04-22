<?php
/**
 * HerdLink - Settings
 */

$require_once_path = __DIR__ . '/../../config/config.php';
require_once $require_once_path;

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

$pageTitle = 'Settings - ' . SITE_NAME;
$pageHeading = 'Settings';
$currentPage = 'settings';

$userId = getCurrentUserId();
$error = '';
$success = '';

// Handle password change BEFORE any output
if (isPost() && post('action') === 'change_password') {
    $currentPassword = post('current_password', '');
    $newPassword = post('new_password', '');
    $confirmPassword = post('confirm_password', '');
    
    if ($newPassword !== $confirmPassword) {
        $error = 'New passwords do not match.';
    } else {
        $result = changePassword($userId, $currentPassword, $newPassword);
        if ($result['success']) {
            $success = 'Password changed successfully!';
        } else {
            $error = $result['error'];
        }
    }
}
// Handle account deletion BEFORE any output
if (isPost() && post('action') === 'delete_account') {
    // optional: require a confirmation checkbox or current password in future
    // Delete user record (will cascade on FK) and then logout
    try {
        // Remove sessions for user
        delete('sessions', 'user_id = ?', [$userId]);
        // Delete user
        delete('users', 'id = ?', [$userId]);
        // Destroy session and cookies
        logoutUser();
        flash('success', 'Your account has been deleted.');
        redirect(url(''));
    } catch (Exception $e) {
        $error = 'Failed to delete account: ' . $e->getMessage();
    }
}
require_once __DIR__ . '/../../includes/dashboard_header.php';

?>

<div class="page-header">
    <div>
        <h1 class="page-title">Settings</h1>
        <p class="page-description">Manage your account settings</p>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success"><?= e($success) ?></div>
<?php endif; ?>

<div class="grid grid-2">
    <!-- Change Password -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Change Password</h3>
        </div>
        <div class="card-body">
            <form method="POST">
                <input type="hidden" name="action" value="change_password">
                
                <div class="form-group">
                    <label class="form-label" for="current_password">Current Password</label>
                    <input 
                        type="password" 
                        id="current_password" 
                        name="current_password" 
                        class="form-input"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="new_password">New Password</label>
                    <input 
                        type="password" 
                        id="new_password" 
                        name="new_password" 
                        class="form-input"
                        required
                    >
                    <span class="form-hint">At least <?= PASSWORD_MIN_LENGTH ?> characters</span>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="confirm_password">Confirm New Password</label>
                    <input 
                        type="password" 
                        id="confirm_password" 
                        name="confirm_password" 
                        class="form-input"
                        required
                    >
                </div>
                
                <button type="submit" class="btn btn-primary">Update Password</button>
            </form>
        </div>
    </div>
    
    <!-- Danger Zone -->
    <div class="card">
        <div class="card-header danger">
            <h3 class="card-title">Danger Zone</h3>
        </div>
        <div class="card-body">
            <p class="text-muted mb-4">Once you delete your account, there is no going back. Please be certain.</p>
            <form method="POST" data-confirm="Are you sure you want to delete your account? This action cannot be undone.">
                <input type="hidden" name="action" value="delete_account">
                <button type="submit" class="btn btn-danger">Delete Account</button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/dashboard_footer.php'; ?>
