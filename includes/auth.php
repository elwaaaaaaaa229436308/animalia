<?php
/**
 * Authentication Functions
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

/**
 * Register a new user
 */
function registerUser($email, $password, $fullName, $username = '', $role = 'owner') {
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'error' => 'Invalid email address'];
    }
    
    // Check if email exists
    $existing = fetchOne("SELECT id FROM users WHERE email = ?", [$email]);
    if ($existing) {
        return ['success' => false, 'error' => 'Email already registered'];
    }
    
    // Validate username
    if (empty($username)) {
        return ['success' => false, 'error' => 'Username is required'];
    }
    
    if (strlen($username) < 3 || strlen($username) > 30) {
        return ['success' => false, 'error' => 'Username must be between 3 and 30 characters'];
    }
    
    if (!preg_match('/^[a-zA-Z0-9_-]+$/', $username)) {
        return ['success' => false, 'error' => 'Username can only contain letters, numbers, underscores, and hyphens'];
    }
    
    // Check if username exists
    $usernameExists = fetchOne("SELECT id FROM users WHERE username = ?", [$username]);
    if ($usernameExists) {
        return ['success' => false, 'error' => 'Username already taken'];
    }
    
    // Validate password
    if (strlen($password) < PASSWORD_MIN_LENGTH) {
        return ['success' => false, 'error' => 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters'];
    }
    
    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert user
    try {
        $userId = insert('users', [
            'email' => $email,
            'username' => $username,
            'password' => $hashedPassword,
            'full_name' => $fullName,
            'role' => $role
        ]);
        
        return ['success' => true, 'user_id' => $userId];
    } catch (Exception $e) {
        return ['success' => false, 'error' => 'Registration failed: ' . $e->getMessage()];
    }
}

/**
 * Login user (with email or username)
 */
function loginUser($email, $password, $remember = false) {
    // Find user by email or username
    $user = fetchOne(
        "SELECT * FROM users WHERE email = ? OR username = ?", 
        [$email, $email]
    );
    
    if (!$user) {
        return ['success' => false, 'error' => 'Invalid email/username or password'];
    }
    
    // Verify password
    if (!password_verify($password, $user['password'])) {
        return ['success' => false, 'error' => 'Invalid email/username or password'];
    }
    
    // Create session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_username'] = $user['username'];
    $_SESSION['user_name'] = $user['full_name'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['logged_in'] = true;
    
    // Handle remember me
    if ($remember) {
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', time() + SESSION_LIFETIME);
        
        // Store session in database
        insert('sessions', [
            'user_id' => $user['id'],
            'token' => $token,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
            'expires_at' => $expires
        ]);
        
        // Set cookie
        setcookie('remember_token', $token, time() + SESSION_LIFETIME, '/', '', false, true);
    }
    
    return ['success' => true, 'user' => $user];
}

/**
 * Logout user
 */
function logoutUser() {
    // Remove remember token if exists
    if (isset($_COOKIE['remember_token'])) {
        delete('sessions', 'token = ?', [$_COOKIE['remember_token']]);
        setcookie('remember_token', '', time() - 3600, '/');
    }
    
    // Destroy session
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
        return true;
    }
    
    // Check remember token
    if (isset($_COOKIE['remember_token'])) {
        $session = fetchOne(
            "SELECT s.*, u.* FROM sessions s 
             JOIN users u ON s.user_id = u.id 
             WHERE s.token = ? AND s.expires_at > NOW()",
            [$_COOKIE['remember_token']]
        );
        
        if ($session) {
            $_SESSION['user_id'] = $session['user_id'];
            $_SESSION['user_email'] = $session['email'];
            $_SESSION['user_username'] = $session['username'];
            $_SESSION['user_name'] = $session['full_name'];
            $_SESSION['user_role'] = $session['role'];
            $_SESSION['logged_in'] = true;
            return true;
        }
    }
    
    return false;
}

/**
 * Get current user
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    return fetchOne("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']]);
}

/**
 * Get current user ID
 */
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Require authentication
 */
function requireAuth() {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/auth/login.php');
        exit;
    }
}

/**
 * Alias for requireAuth
 */
function requireLogin() {
    requireAuth();
}

/**
 * Require specific role
 */
function requireRole($roles) {
    requireAuth();
    if (!is_array($roles)) {
        $roles = [$roles];
    }
    if (!in_array($_SESSION['user_role'], $roles)) {
        header('HTTP/1.1 403 Forbidden');
        die('Access denied');
    }
}

/**
 * Generate CSRF token
 */
function generateCsrfToken() {
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

/**
 * Verify CSRF token
 */
function verifyCsrfToken($token) {
    return isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

/**
 * Update user profile
 */
function updateProfile($userId, $data) {
    $allowed = ['full_name', 'phone', 'location', 'bio', 'website', 'avatar_url'];
    $updateData = array_intersect_key($data, array_flip($allowed));
    
    if (empty($updateData)) {
        return false;
    }
    
    return update('users', $updateData, 'id = :user_id', ['user_id' => $userId]) > 0;
}

/**
 * Change password
 */
function changePassword($userId, $currentPassword, $newPassword) {
    $user = fetchOne("SELECT password FROM users WHERE id = ?", [$userId]);
    
    if (!$user || !password_verify($currentPassword, $user['password'])) {
        return ['success' => false, 'error' => 'Current password is incorrect'];
    }
    
    if (strlen($newPassword) < PASSWORD_MIN_LENGTH) {
        return ['success' => false, 'error' => 'New password must be at least ' . PASSWORD_MIN_LENGTH . ' characters'];
    }
    
    $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
    update('users', ['password' => $hashed], 'id = :user_id', ['user_id' => $userId]);
    
    return ['success' => true];
}
