<?php
/**
 * HerdLink - Logout
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

logoutUser();
flash('success', 'You have been logged out successfully.');
redirect(url('auth/login.php'));
