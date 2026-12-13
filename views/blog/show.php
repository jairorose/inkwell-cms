<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title><?= esc($post['title']) ?> - Inkwell</title>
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
        <a href="index.php?action=auth_login_form">Log in</a>
    </nav>
</header>

<main class="public">
    <article class="article">
        <div class="kicker"><?= esc($post['created_at']) ?></div>
        <h1><?= esc($post['title']) ?></h1>
        <div class="cover c0"></div>
        <div class="post-content"><?= esc($post['content']) ?></div>
        <a href="index.php?action=blog_index">‹ All posts</a>
    </article>
</main>
</body>
</html>
