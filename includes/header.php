<?php
require_once __DIR__ . '/functions.php';
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$minimalLayout = $minimalLayout ?? false;
$user = getCurrentUser();
$initials = $user ? strtoupper(substr($user['username'], 0, 2)) : 'CF';
$isMyPostsPage = $currentPage === 'list' && isset($_GET['mine']);
$mainNavItems = [
    ['id' => 'dashboard', 'label' => 'Dashboard', 'icon' => '📊', 'href' => 'dashboard.php', 'auth' => true],
    ['id' => 'list', 'label' => 'Browse Items', 'icon' => '🔍', 'href' => 'list.php', 'auth' => false],
    ['id' => 'post_item', 'label' => 'Post Item', 'icon' => '➕', 'href' => 'post_item.php', 'auth' => true],
];
$isActivePage = static function (string $pageId) use ($currentPage): bool {
    return $currentPage === $pageId;
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? clean($pageTitle) . ' — ' : '' ?>CampusFinder</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="<?= $minimalLayout ? 'auth-shell-page' : 'app-shell' ?>">
<?php if ($minimalLayout): ?>
    <div class="toast-stack toast-stack-auth">
        <?php if ($msg = flash('success')): ?>
            <div class="toast toast-success" id="flash-success"><?= $msg ?></div>
        <?php endif; ?>
        <?php if ($msg = flash('error')): ?>
            <div class="toast toast-error" id="flash-error"><?= $msg ?></div>
        <?php endif; ?>
    </div>
<?php else: ?>
    <nav class="top-navbar">
        <div class="nav-brand">
            <a href="index.php" class="logo-link">
                <span class="logo-icon">🧭</span>
                <span class="logo-text">FindmyItem</span>
            </a>
        </div>
        <div class="nav-search">
            <form action="list.php" method="GET" class="search-form">
                <input
                    type="text"
                    name="search"
                    placeholder="Search by item, location, category..."
                    class="nav-search-input"
                    value="<?= clean($_GET['search'] ?? '') ?>"
                >
                <button type="submit" class="nav-search-btn" aria-label="Search items">🔎</button>
            </form>
        </div>
        <div class="nav-actions">
            <button type="button" class="nav-icon-btn" aria-label="Notifications" title="Notifications">🔔</button>
            <?php if (isLoggedIn() && $user): ?>
                <a href="profile.php" class="user-avatar" title="<?= clean($user['username']) ?>">
                    <?= clean($initials) ?>
                </a>
            <?php else: ?>
                <a href="login.php" class="btn btn-sm btn-ghost">Login</a>
                <a href="signup.php" class="btn btn-sm btn-primary">Sign Up</a>
            <?php endif; ?>
        </div>
    </nav>
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-section">
            <span class="sidebar-label">Main</span>
            <ul class="sidebar-nav">
                <?php foreach ($mainNavItems as $item): ?>
                    <?php if (!$item['auth'] || isLoggedIn()): ?>
                        <li>
                            <a href="<?= $item['href'] ?>" class="sidebar-link <?= $isActivePage($item['id']) ? 'active' : '' ?>">
                                <span class="sidebar-icon"><?= $item['icon'] ?></span>
                                <span class="sidebar-text"><?= $item['label'] ?></span>
                            </a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php if (isLoggedIn()): ?>
            <div class="sidebar-section">
                <span class="sidebar-label">Account</span>
                <ul class="sidebar-nav">
                    <li>
                        <a href="list.php?mine=1" class="sidebar-link <?= $isMyPostsPage ? 'active' : '' ?>">
                            <span class="sidebar-icon">🗂️</span>
                            <span class="sidebar-text">My Posts</span>
                        </a>
                    </li>
                    <li>
                        <a href="profile.php" class="sidebar-link <?= $isActivePage('profile') ? 'active' : '' ?>">
                            <span class="sidebar-icon">👤</span>
                            <span class="sidebar-text">Profile</span>
                        </a>
                    </li>
                    <li>
                        <a href="logout.php" class="sidebar-link">
                            <span class="sidebar-icon">🚪</span>
                            <span class="sidebar-text">Logout</span>
                        </a>
                    </li>
                </ul>
            </div>
        <?php endif; ?>
    </aside>
    <nav class="mobile-nav">
        <a href="index.php" class="mobile-nav-link <?= $isActivePage('index') ? 'active' : '' ?>">
            <span class="mobile-nav-icon">🏠</span>
            <span class="mobile-nav-label">Home</span>
        </a>
        <a href="list.php" class="mobile-nav-link <?= $isActivePage('list') ? 'active' : '' ?>">
            <span class="mobile-nav-icon">🔍</span>
            <span class="mobile-nav-label">Browse</span>
        </a>
        <?php if (isLoggedIn()): ?>
            <a href="post_item.php" class="mobile-nav-link mobile-nav-fab <?= $isActivePage('post_item') ? 'active' : '' ?>">
                <span class="mobile-nav-icon">➕</span>
            </a>
            <a href="dashboard.php" class="mobile-nav-link <?= $isActivePage('dashboard') ? 'active' : '' ?>">
                <span class="mobile-nav-icon">📊</span>
                <span class="mobile-nav-label">Dash</span>
            </a>
            <a href="profile.php" class="mobile-nav-link <?= $isActivePage('profile') ? 'active' : '' ?>">
                <span class="mobile-nav-icon">👤</span>
                <span class="mobile-nav-label">Profile</span>
            </a>
        <?php else: ?>
            <a href="login.php" class="mobile-nav-link <?= $isActivePage('login') ? 'active' : '' ?>">
                <span class="mobile-nav-icon">🔐</span>
                <span class="mobile-nav-label">Login</span>
            </a>
        <?php endif; ?>
    </nav>
    <main class="main-content">
        <div class="toast-stack">
            <?php if ($msg = flash('success')): ?>
                <div class="toast toast-success" id="flash-success"><?= $msg ?></div>
            <?php endif; ?>
            <?php if ($msg = flash('error')): ?>
                <div class="toast toast-error" id="flash-error"><?= $msg ?></div>
            <?php endif; ?>
        </div>
<?php endif; ?>
