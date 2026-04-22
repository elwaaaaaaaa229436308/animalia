<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? SITE_NAME) ?></title>
    <meta name="description" content="<?= e($pageDescription ?? SITE_DESCRIPTION) ?>">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php if (isset($showPublicNav) && $showPublicNav): ?>
    <header class="header">
        <nav class="nav">
            <div class="logo">
                <div class="logo-icon">
                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
                        <circle cx="6" cy="4.5" r="2" fill="#000"/>
                        <circle cx="12" cy="4.5" r="2" fill="#000"/>
                        <circle cx="3.5" cy="9" r="1.6" fill="#000"/>
                        <circle cx="14.5" cy="9" r="1.6" fill="#000"/>
                        <path d="M9 7.5C6.5 7.5 5 9.2 5 11.2C5 13.2 6.5 15 9 15C11.5 15 13 13.2 13 11.2C13 9.2 11.5 7.5 9 7.5Z" fill="#000"/>
                    </svg>
                </div>
                <div class="logo-text"><?= SITE_NAME ?></div>
            </div>
            <div class="nav-links">
                <a class="nav-link" href="<?= url() ?>#features">Community</a>
                <a class="nav-link" href="<?= url() ?>#species">Farms</a>
                <a class="nav-link" href="<?= url() ?>#marketplace">Marketplace</a>
                <a class="nav-link" href="<?= url() ?>#vets">Vets</a>
                <a class="nav-link" href="<?= url() ?>#pricing">Pricing</a>
            </div>
            <div class="nav-actions">
                <?php if (isLoggedIn()): ?>
                    <a href="<?= url('dashboard') ?>" class="btn-green">Dashboard</a>
                    <a href="<?= url('auth/logout.php') ?>" class="btn-ghost">Sign out</a>
                <?php else: ?>
                    <button class="btn-ghost" onclick="location.href='<?= url('auth/login.php') ?>'">Sign in</button>
                    <button class="btn-green" onclick="location.href='<?= url('auth/register.php') ?>'">Join free</button>
                <?php endif; ?>
            </div>
        </nav>
    </header>
    <?php endif; ?>

    <?php if (hasFlash('success')): ?>
    <div class="alert alert-success"><?= e(flash('success')) ?></div>
    <?php endif; ?>

    <?php if (hasFlash('error')): ?>
    <div class="alert alert-danger"><?= e(flash('error')) ?></div>
    <?php endif; ?>
