<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>Dashboard - Ink</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/components.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
<!-- PHP: check the session here, then include the admin header and menu -->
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
        <a href="index.php?action=auth_dashboard" class="active" aria-current="page">Dashboard</a>
        <a href="index.php?action=auth_show_posts">Posts</a>
        <a href="index.php?action=blog_create">New post</a>
        <a href="index.php?action=tag_index">Tags</a>
    </nav>

    <main class="content">
        <div class="page-head">
            <h1>Dashboard</h1>
            <a class="btn primary" href="index.php?action=blog_create">New post</a>
        </div>

        <div class="stats">
            <div class="panel stat"><strong><?= $postCount ?></strong><span>Posts</span></div>
            <div class="panel stat"><strong><?= $publishedCount ?></strong><span>Published</span></div>
            <div class="panel stat"><strong><?= $draftCount ?></strong><span>Drafts</span></div>
            <div class="panel stat"><strong><?= $tagCount ?></strong><span>Tags</span></div>
        </div>
    </main>
</div>
</body>
</html>
