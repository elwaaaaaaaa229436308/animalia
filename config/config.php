<?php
// Start output buffering to avoid "headers already sent" issues when redirects occur
if (!ob_get_level()) ob_start();
/**
 * Animalia Configuration File
 * Update these settings for your local environment
 */

// Error reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Site settings
define('SITE_NAME', 'Animalia');

// Auto-detect site URL - handles localhost/herdlink and any subdirectory setup
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');

// Find the base path by looking for known subdirectories and removing them
$knownSubdirs = ['/auth', '/dashboard/animals', '/dashboard/farms', '/dashboard/alerts', 
                 '/dashboard/marketplace', '/dashboard/community', '/dashboard/profile', 
                 '/dashboard/settings', '/dashboard', '/api', '/includes', '/config'];
$basePath = $scriptDir;
foreach ($knownSubdirs as $subdir) {
    if (strpos($basePath, $subdir) !== false) {
        $basePath = substr($basePath, 0, strpos($basePath, $subdir));
        break;
    }
}
$basePath = rtrim($basePath, '/');

define('SITE_URL', $protocol . $host . $basePath);
define('SITE_DESCRIPTION', 'Smart Animal Management Platform');

// Database settings - UPDATE THESE FOR YOUR KALI LINUX SETUP
define('DB_HOST', 'localhost');
define('DB_NAME', 'animalia');
define('DB_USER', 'root');           // Change if needed
define('DB_PASS', 'root');           // MySQL password
define('DB_CHARSET', 'utf8mb4');

// Session settings
define('SESSION_NAME', 'animalia_session');
define('SESSION_LIFETIME', 86400 * 7); // 7 days

// File upload settings
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_FILE_SIZE', 100 * 1024 * 1024); // 100MB for videos
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp', 'mp4', 'webm', 'mov', 'avi', 'mkv', 'flv']);
define('MAX_IMAGE_SIZE', 5 * 1024 * 1024); // 5MB for images
define('MAX_VIDEO_SIZE', 100 * 1024 * 1024); // 100MB for videos
define('IMAGE_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);
define('VIDEO_EXTENSIONS', ['mp4', 'webm', 'mov', 'avi', 'mkv', 'flv']);

// Pagination
define('ITEMS_PER_PAGE', 12);

// Security
define('CSRF_TOKEN_NAME', 'csrf_token');
define('PASSWORD_MIN_LENGTH', 6);

// Timezone
date_default_timezone_set('America/Chicago');

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}
