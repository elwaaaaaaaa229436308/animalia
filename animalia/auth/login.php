<?php
/**
 * Animalia - Login Page
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect(url('dashboard'));
}

$pageTitle = 'Login - ' . SITE_NAME;
$error = '';

// Handle form submission
if (isPost()) {
    $email = trim(post('email', ''));
    $password = post('password', '');
    $remember = post('remember') === 'on';
    
    if (empty($email) || empty($password)) {
        $error = 'Please enter your email and password.';
    } else {
        $result = loginUser($email, $password, $remember);
        
        if ($result['success']) {
            redirect(url('dashboard'));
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
                <h2>Welcome back</h2>
                <p class="text-muted">Sign in to manage your animals</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= e($error) ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" data-validate>
                <div class="form-group">
                    <label class="form-label" for="email">Email or Username</label>
                    <input 
                        type="text" 
                        id="email" 
                        name="email" 
                        class="form-input" 
                        placeholder="you@example.com or username"
                        value="<?= e(post('email', '')) ?>"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-input" 
                        placeholder="Enter your password"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label class="form-checkbox">
                        <input type="checkbox" name="remember">
                        <span>Remember me for 7 days</span>
                    </label>
                </div>
                
                <button type="submit" class="btn btn-green" style="width: 100%;">
                    Sign In
                </button>
            </form>
            
            <div class="auth-footer">
                <p>Don't have an account? <a href="<?= url('auth/register.php') ?>">Sign up for free</a></p>
            </div>
        </div>
    </div>
</div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
