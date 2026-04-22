<?php
/**
 * HerdLink - Profile
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

requireLogin();

$userId = getCurrentUserId();
$user = getCurrentUser();
$error = '';
$success = '';

// Handle form submission BEFORE any output
if (isPost()) {
    $fullName = trim(post('full_name', ''));
    $phone = trim(post('phone', ''));
    $location = trim(post('location', ''));
    $bio = trim(post('bio', ''));
    $website = trim(post('website', ''));
    
    $updateData = [
        'full_name' => $fullName,
        'phone' => $phone,
        'location' => $location,
        'bio' => $bio,
        'website' => $website
    ];
    
    // Handle avatar upload
    if (!empty($_FILES['avatar']['name'])) {
        $result = uploadFile($_FILES['avatar'], 'avatars');
        if ($result['success']) {
            $updateData['avatar_url'] = $result['url'];
            $success = 'Avatar uploaded successfully! ';
        } else {
            $error = $result['error'];
        }
    }
    
    if (empty($fullName)) {
        $error = 'Please enter your name.';
    } else {
        if ($error) {
            // Only do profile update if no file upload error
        } else {
            $updated = updateProfile($userId, $updateData);
            
            if ($updated) {
                $_SESSION['user_name'] = $fullName;
                $success .= 'Profile updated successfully!';
                $user = getCurrentUser(); // Refresh user data
            } else {
                $error = 'Failed to update profile.';
            }
        }
    }
}

// Get stats
$animalsCount = getUserAnimalsCount($userId);
$farmsCount = getUserFarmsCount($userId);

// Now include the header after all redirects are done
$pageTitle = 'Profile - ' . SITE_NAME;
$pageHeading = 'Profile';
$currentPage = 'profile';
require_once __DIR__ . '/../../includes/dashboard_header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">My Profile</h1>
        <p class="page-description">Manage your account information</p>
    </div>
    <div class="page-actions">
        <a href="<?= profileUrl($userId) ?>" class="btn btn-outline">
            View Public Profile
        </a>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success"><?= e($success) ?></div>
<?php endif; ?>

<div class="grid grid-2">
    <!-- Profile Info -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Profile Information</h3>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label class="form-label" for="avatar">Profile Picture</label>
                    <div style="display: flex; gap: 1.5rem; align-items: flex-start; margin-bottom: 1rem;">
                        <div style="flex-shrink: 0;">
                            <div style="width: 80px; height: 80px; border-radius: 50%; background: var(--color-primary); display: flex; align-items: center; justify-content: center; color: white; font-size: 32px; font-weight: 600;">
                                <?php if ($user['avatar_url']): ?>
                                    <img src="<?= e($user['avatar_url']) ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;" alt="Avatar">
                                <?php else: ?>
                                    <?= strtoupper(substr($user['full_name'] ?? $user['email'], 0, 1)) ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div style="flex: 1;">
                            <input 
                                type="file" 
                                id="avatar" 
                                name="avatar" 
                                class="form-input"
                                accept="image/*"
                            >
                            <span class="form-hint">Upload JPG, PNG or GIF. Max 5MB.</span>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="full_name">Full Name</label>
                    <input 
                        type="text" 
                        id="full_name" 
                        name="full_name" 
                        class="form-input"
                        value="<?= e($user['full_name'] ?? '') ?>"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input 
                        type="email" 
                        id="email" 
                        class="form-input"
                        value="<?= e($user['email']) ?>"
                        disabled
                    >
                    <span class="form-hint">Email cannot be changed</span>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="phone">Phone</label>
                    <input 
                        type="tel" 
                        id="phone" 
                        name="phone" 
                        class="form-input"
                        placeholder="+1 (555) 123-4567"
                        value="<?= e($user['phone'] ?? '') ?>"
                    >
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="location">Location</label>
                    <input 
                        type="text" 
                        id="location" 
                        name="location" 
                        class="form-input"
                        placeholder="City, State, Country"
                        value="<?= e($user['location'] ?? '') ?>"
                    >
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="website">Website</label>
                    <input 
                        type="url" 
                        id="website" 
                        name="website" 
                        class="form-input"
                        placeholder="https://yourwebsite.com"
                        value="<?= e($user['website'] ?? '') ?>"
                    >
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="bio">Bio</label>
                    <textarea 
                        id="bio" 
                        name="bio" 
                        class="form-textarea"
                        placeholder="Tell us about yourself..."
                    ><?= e($user['bio'] ?? '') ?></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </form>
        </div>
    </div>
    
    <!-- Stats & Account -->
    <div>
        <!-- Stats -->
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Your Stats</h3>
            </div>
            <div class="card-body">
                <div class="flex-between mb-3" style="padding-bottom: 0.75rem; border-bottom: 1px solid var(--color-border);">
                    <span class="text-muted">Animals</span>
                    <span style="font-weight: 600;"><?= $animalsCount ?></span>
                </div>
                <div class="flex-between mb-3" style="padding-bottom: 0.75rem; border-bottom: 1px solid var(--color-border);">
                    <span class="text-muted">Farms</span>
                    <span style="font-weight: 600;"><?= $farmsCount ?></span>
                </div>
                <div class="flex-between mb-3" style="padding-bottom: 0.75rem; border-bottom: 1px solid var(--color-border);">
                    <span class="text-muted">Role</span>
                    <span class="badge badge-primary"><?= e(ucfirst($user['role'])) ?></span>
                </div>
                <div class="flex-between">
                    <span class="text-muted">Member since</span>
                    <span><?= formatDate($user['created_at']) ?></span>
                </div>
            </div>
        </div>
        
        <!-- Change Password -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Security</h3>
            </div>
            <div class="card-body">
                <a href="<?= url('dashboard/settings') ?>" class="btn btn-outline" style="width: 100%;">
                    Change Password
                </a>
                <hr style="margin: 1.5rem 0; border: 0; border-top: 1px solid var(--color-border);">
                <a href="<?= url('auth/logout.php') ?>" class="btn btn-danger" style="width: 100%;">
                    Log Out
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/dashboard_footer.php'; ?>
