<?php
$pageTitle = $pageTitle ?? 'Inkwell';
$activeMenu = $activeMenu ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title><?= esc($pageTitle) ?> - Inkwell</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/components.css">
    <link rel="stylesheet" href="css/<?= $activeMenu !== null ? 'admin' : 'public' ?>.css">
    <script src="js/app.js" defer></script>
</head>
<body>
<?php if ($activeMenu !== null): ?>
<header class="topbar wide">
    <nav class="topbar-inner" aria-label="Main">
        <a class="brand" href="index.php?action=auth_dashboard">Inkwell Admin</a>
        <a href="index.php">View site</a>
        <form class="inline-form" action="index.php" method="post">
            <input type="hidden" name="action" value="auth_logout">
            <?= csrf_field(); ?>
            <button type="submit" class="link">Log out</button>
        </form>
    </nav>
</header>

<div class="admin">
    <nav class="menu" aria-label="Admin">
        <a href="index.php?action=auth_dashboard"<?= $activeMenu === 'dashboard' ? ' class="active" aria-current="page"' : '' ?>>Dashboard</a>
        <a href="index.php?action=auth_show_posts"<?= $activeMenu === 'posts' ? ' class="active" aria-current="page"' : '' ?>>Posts</a>
        <a href="index.php?action=blog_create"<?= $activeMenu === 'new' ? ' class="active" aria-current="page"' : '' ?>>New post</a>
        <a href="index.php?action=tag_index"<?= $activeMenu === 'tags' ? ' class="active" aria-current="page"' : '' ?>>Tags</a>
    </nav>
<?php else: ?>
<header class="topbar">
    <nav class="topbar-inner" aria-label="Main">
        <a class="brand" href="index.php">Inkwell</a>
        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="index.php?action=blog_index">Blog</a>
            <a href="index.php?action=auth_login_form">Log in</a>
        <?php else: ?>
            <a href="index.php?action=auth_dashboard">Dashboard</a>
            <form class="inline-form" action="index.php" method="post">
                <input type="hidden" name="action" value="auth_logout">
                <?= csrf_field(); ?>
                <button type="submit" class="link">Log out</button>
            </form>
        <?php endif; ?>
    </nav>
</header>
<?php endif; ?>
