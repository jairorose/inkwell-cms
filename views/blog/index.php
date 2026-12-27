<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>Blog - Inkwell</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/components.css">
    <link rel="stylesheet" href="css/public.css">
</head>
<body>
<!-- PHP: include header -->
<header class="topbar">
    <nav class="topbar-inner" aria-label="Main">
        <a class="brand" href="index.php">Inkwell</a>
        <a href="#">Blog</a>
        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="index.php?action=auth_login_form">Log in</a>
        <?php else: ?>
            <form class="inline-form" action="index.php" method="post">
                <input type="hidden" name="action" value="auth_logout">
                <?= csrf_field(); ?>
                <button type="submit" class="link">Log out</button>
            </form>
        <?php endif; ?>
    </nav>
</header>

<main class="public">
    <div class="hero">
        <h1>Inkwell blog</h1>
        <p>About writing and other things.</p>
    </div>

    <nav class="filter" aria-label="Filter by tag">
        <a href="index.php"<?= $activeTag === '' ? ' aria-current="true"' : '' ?>>All</a>
        <?php foreach ($filterTags as $tag): ?>
            <a href="index.php?tag=<?= urlencode($tag['name']) ?>"<?= $activeTag === $tag['name'] ? ' aria-current="true"' : '' ?>><?= esc($tag['name']) ?></a>
        <?php endforeach; ?>
    </nav>

    <div class="grid">
        <?php if(empty($posts)): ?>
            <p class="empty"><?= $activeTag === '' ? 'No blogs to see here..' : 'No posts with this tag yet.' ?></p>
        <?php else: ?>
            <?php foreach($posts as $post): ?>
                <a class="card" href="index.php?action=blog_show&id=<?= $post['id'] ?>">
                    <div class="cover c0"></div>
                    <div class="card-text">
                        <h2><?= esc($post['title']) ?></h2>
                        <p>Good design starts with leaving things out. What remains gets room to breathe.</p>
                        <?php if (!empty($postTags[$post['id']])): ?>
                            <div class="tags">
                                <?php foreach ($postTags[$post['id']] as $name): ?>
                                    <span class="tag"><?= esc($name) ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>
</body>
</html>
