<?php

$errors = $_SESSION['errors'] ?? null;
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>New post - InkWell</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/components.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
<!-- PHP: check the session here, then include the admin header and menu -->
<header class="topbar wide">
    <nav class="topbar-inner" aria-label="Main">
        <a class="brand" href="index.php?action=auth_dashboard">InkWell Admin</a>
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
        <a href="index.php?action=auth_dashboard">Dashboard</a>
        <a href="index.php?action=auth_show_posts">Posts</a>
        <a href="index.php?action=blog_create" class="active" aria-current="page">New post</a>
        <a href="index.php?action=tag_index">Tags</a>
    </nav>

    <main class="content">
        <div class="page-head">
            <h1>New post</h1>
        </div>
        <?php if (isset($errors)): ?>
            <?php foreach($errors as $error): ?>
                <p class="alert" role="alert"><?= esc($error) ?></p>
            <?php endforeach; ?>
        <?php endif; ?>
        <form class="edit-grid" action="index.php" method="post">
            <input type="hidden" name="action" value="blog_store">
            <?= csrf_field(); ?>

            <section class="panel sheet">
                <input class="title-input" type="text" name="title" placeholder="Title" aria-label="Title" value="<?= esc($old->title ?? '') ?>" required>
                <textarea class="content-input" name="content" placeholder="Start writing…" aria-label="Content" required><?= esc($old->content ?? '') ?></textarea>
            </section>

            <aside class="side">
                <div class="panel box">
                    <h2>Publish</h2>
                    <div class="buttons">
                        <button type="submit" class="btn primary" name="status" value="published">Publish</button>
                        <button type="submit" class="btn secondary" name="status" value="draft">Save draft</button>
                    </div>
                </div>

                <?php require __DIR__ . '/tag_checkboxes.php'; ?>
            </aside>
        </form>
    </main>
</div>
</body>
</html>
