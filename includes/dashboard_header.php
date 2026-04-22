<?php
/**
 * Animalia - Dashboard Layout
 */

if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/../config/config.php';
}
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';

// Require authentication
requireAuth();

$currentUser = getCurrentUser();
$currentPage = $currentPage ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Dashboard - ' . SITE_NAME) ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="dashboard-layout">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <a href="<?= url() ?>" class="logo">
                    <span class="logo-icon">&#x1F43E;</span>
                    <span class="logo-text"><?= SITE_NAME ?></span>
                </a>
            </div>
            
            <nav class="sidebar-nav">
                <div class="sidebar-section">
                    <div class="sidebar-section-title">Main</div>
                    <a href="<?= url('dashboard') ?>" class="sidebar-link <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
                        <span class="sidebar-link-icon">&#x1F3E0;</span>
                        Dashboard
                    </a>
                    <a href="<?= url('dashboard/animals') ?>" class="sidebar-link <?= $currentPage === 'animals' ? 'active' : '' ?>">
                        <span class="sidebar-link-icon">&#x1F43E;</span>
                        My Animals
                    </a>
                    <a href="<?= url('dashboard/farms') ?>" class="sidebar-link <?= $currentPage === 'farms' ? 'active' : '' ?>">
                        <span class="sidebar-link-icon">&#x1F3E1;</span>
                        Farms
                    </a>
                    <a href="<?= url('dashboard/alerts') ?>" class="sidebar-link <?= $currentPage === 'alerts' ? 'active' : '' ?>">
                        <span class="sidebar-link-icon">&#x1F514;</span>
                        Alerts
                    </a>
                </div>
                
                <div class="sidebar-section">
                    <div class="sidebar-section-title">Discover</div>
                    <a href="<?= url('dashboard/marketplace') ?>" class="sidebar-link <?= $currentPage === 'marketplace' ? 'active' : '' ?>">
                        <span class="sidebar-link-icon">&#x1F6D2;</span>
                        Marketplace
                    </a>
                    <a href="<?= url('dashboard/community') ?>" class="sidebar-link <?= $currentPage === 'community' ? 'active' : '' ?>">
                        <span class="sidebar-link-icon">&#x1F465;</span>
                        Community
                    </a>
                    <a href="<?= url('dashboard/groups') ?>" class="sidebar-link <?= $currentPage === 'groups' ? 'active' : '' ?>">
                        <span class="sidebar-link-icon">👥</span>
                        Groups
                    </a>
                    <a href="<?= url('dashboard/groups/invitations.php') ?>" class="sidebar-link <?= $currentPage === 'invitations' ? 'active' : '' ?>">
                        <span class="sidebar-link-icon">📬</span>
                        Invitations
                    </a>
                </div>
                
                <?php if ($currentUser['role'] === 'admin'): ?>
                <div class="sidebar-section">
                    <div class="sidebar-section-title">Administration</div>
                    <a href="<?= url('admin') ?>" class="sidebar-link <?= $currentPage === 'admin' ? 'active' : '' ?>">
                        <span class="sidebar-link-icon">📊</span>
                        Dashboard
                    </a>
                    <a href="<?= url('admin/users.php') ?>" class="sidebar-link <?= $currentPage === 'admin-users' ? 'active' : '' ?>">
                        <span class="sidebar-link-icon">👥</span>
                        Users
                    </a>
                    <a href="<?= url('admin/groups.php') ?>" class="sidebar-link <?= $currentPage === 'admin-groups' ? 'active' : '' ?>">
                        <span class="sidebar-link-icon">🏘️</span>
                        Groups
                    </a>
                </div>
                <?php endif; ?>
                
                <div class="sidebar-section">
                    <div class="sidebar-section-title">Account</div>
                    <a href="<?= url('dashboard/profile') ?>" class="sidebar-link <?= $currentPage === 'profile' ? 'active' : '' ?>">
                        <span class="sidebar-link-icon">👤</span>
                        <span>@<?= e($_SESSION['user_username'] ?? 'user') ?></span>
                    </a>
                    <a href="<?= url('dashboard/settings') ?>" class="sidebar-link <?= $currentPage === 'settings' ? 'active' : '' ?>">
                        <span class="sidebar-link-icon">&#x2699;</span>
                        Settings
                    </a>
                </div>
            </nav>
            
            <div class="sidebar-footer">
                <a href="<?= url('auth/logout.php') ?>" class="sidebar-link">
                    <span class="sidebar-link-icon">&#x1F6AA;</span>
                    Logout
                </a>
            </div>
        </aside>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <header class="dashboard-header">
                <div class="dashboard-header-left">
                    <button class="btn btn-ghost btn-icon" id="sidebarToggle" style="display: none;">
                        <span>&#x2630;</span>
                    </button>
                    <h1 class="text-lg" style="font-weight: 600;"><?= e($pageHeading ?? 'Dashboard') ?></h1>
                </div>
                
                <div class="dashboard-header-right">
                    <!-- Notifications -->
                    <button class="btn btn-ghost btn-icon" title="Notifications">
                        <span>&#x1F514;</span>
                    </button>
                    
                    <!-- User Menu -->
                    <div class="user-menu">
                        <div class="user-menu-trigger">
                            <div class="user-avatar">
                                <?php if ($currentUser['avatar_url']): ?>
                                    <img src="<?= e($currentUser['avatar_url']) ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;" alt="Avatar">
                                <?php else: ?>
                                    <?= strtoupper(substr($currentUser['full_name'] ?? $currentUser['email'], 0, 1)) ?>
                                <?php endif; ?>
                            </div>
                            <span class="text-sm"><?= e($currentUser['full_name'] ?? $currentUser['email']) ?></span>
                        </div>
                        <div class="user-menu-dropdown">
                            <a href="<?= profileUrl(getCurrentUserId()) ?>" class="user-menu-item">View Public Profile</a>
                            <a href="<?= url('dashboard/profile') ?>" class="user-menu-item">Edit Profile</a>
                            <a href="<?= url('dashboard/settings') ?>" class="user-menu-item">Settings</a>
                            <hr style="margin: 0.5rem 0; border: 0; border-top: 1px solid var(--color-border);">
                            <a href="<?= url('auth/logout.php') ?>" class="user-menu-item danger">Logout</a>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Page Content -->
            <main class="dashboard-content">
                <?php if (hasFlash('success')): ?>
                    <div class="alert alert-success"><?= e(flash('success')) ?></div>
                <?php endif; ?>
                
                <?php if (hasFlash('error')): ?>
                    <div class="alert alert-danger"><?= e(flash('error')) ?></div>
                <?php endif; ?>
