<?php
/**
 * Animalia - Registration Page
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect(url('dashboard'));
}

$pageTitle = 'Sign Up - ' . SITE_NAME;
$error = '';
$success = '';

// Handle form submission
if (isPost()) {
    $fullName = trim(post('full_name', ''));
    $username = trim(post('username', ''));
    $email = trim(post('email', ''));
    $password = post('password', '');
    $passwordConfirm = post('password_confirm', '');
    $role = post('role', 'owner');
    
    // Validate inputs
    if (empty($fullName) || empty($username) || empty($email) || empty($password)) {
        $error = 'Please fill in all required fields.';
    } elseif ($password !== $passwordConfirm) {
        $error = 'Passwords do not match.';
    } elseif (!in_array($role, ['owner', 'breeder', 'farm_manager', 'vet'])) {
        $error = 'Invalid role selected.';
    } else {
        $result = registerUser($email, $password, $fullName, $username, $role);
        
        if ($result['success']) {
            // Auto-login after registration
            $loginResult = loginUser($email, $password);
            if ($loginResult['success']) {
                flash('success', 'Welcome to Animalia! Your account has been created.');
                redirect(url('dashboard'));
            } else {
                $success = 'Account created successfully! You can now log in.';
            }
        } else {
            $error = $result['error'];
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="auth-page">
    <div class="auth-card card">
        <div class="card-body">
            <div class="auth-header">
                <a href="<?= url() ?>" class="logo">
                    <svg width="24" height="24" viewBox="0 0 18 18" fill="none">
                        <circle cx="6" cy="4.5" r="2" fill="currentColor"/>
                        <circle cx="12" cy="4.5" r="2" fill="currentColor"/>
                        <circle cx="3.5" cy="9" r="1.6" fill="currentColor"/>
                        <circle cx="14.5" cy="9" r="1.6" fill="currentColor"/>
                        <path d="M9 7.5C6.5 7.5 5 9.2 5 11.2C5 13.2 6.5 15 9 15C11.5 15 13 13.2 13 11.2C13 9.2 11.5 7.5 9 7.5Z" fill="currentColor"/>
                    </svg>
                    <span class="logo-text"><?= SITE_NAME ?></span>
                </a>
                <h2>Create an account</h2>
                <p class="text-muted">Join the community of animal owners & managers</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= e($error) ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?= e($success) ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" data-validate>
                <div class="form-group">
                    <label class="form-label" for="full_name">Full Name *</label>
                    <input 
                        type="text" 
                        id="full_name" 
                        name="full_name" 
                        class="form-input" 
                        placeholder="John Doe"
                        value="<?= e(post('full_name', '')) ?>"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="username">Username *</label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        class="form-input" 
                        placeholder="john_doe_123"
                        value="<?= e(post('username', '')) ?>"
                        maxlength="30"
                        required
                    >
                    <span class="form-hint">3-30 characters, letters, numbers, _, - only</span>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="email">Email *</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="form-input" 
                        placeholder="you@example.com"
                        value="<?= e(post('email', '')) ?>"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="role">I am a...</label>
                    <select id="role" name="role" class="form-select">
                        <option value="owner" <?= post('role') === 'owner' ? 'selected' : '' ?>>Pet/Animal Owner</option>
                        <option value="breeder" <?= post('role') === 'breeder' ? 'selected' : '' ?>>Breeder</option>
                        <option value="farm_manager" <?= post('role') === 'farm_manager' ? 'selected' : '' ?>>Farm Manager</option>
                        <option value="vet" <?= post('role') === 'vet' ? 'selected' : '' ?>>Veterinarian</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password">Password *</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-input" 
                        placeholder="At least 6 characters"
                        required
                    >
                    <span class="form-hint">Must be at least <?= PASSWORD_MIN_LENGTH ?> characters</span>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password_confirm">Confirm Password *</label>
                    <input 
                        type="password" 
                        id="password_confirm" 
                        name="password_confirm" 
                        class="form-input" 
                        placeholder="Repeat your password"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label class="form-checkbox">
                        <input type="checkbox" name="terms" required>
                        <span>I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a></span>
                    </label>
                </div>
                
                <button type="submit" class="btn btn-green" style="width: 100%;">
                    Create Account
                </button>
            </form>
            
            <div class="auth-footer">
                <p>Already have an account? <a href="<?= url('auth/login.php') ?>">Sign in</a></p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
