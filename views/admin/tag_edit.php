<?php $errors = $_SESSION['errors'] ?? null; ?>
<?php $old = $_SESSION['old'] ?? []; ?>
<?php unset($_SESSION['errors'], $_SESSION['old']); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>Edit tag - InkWell</title>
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
        <a href="index.php?action=blog_create">New post</a>
        <a href="index.php?action=tag_index" class="active" aria-current="page">Tags</a>
    </nav>

    <main class="content">
        <div class="page-head">
            <h1>Edit tag</h1>
        </div>

        <?php if (isset($errors)): ?>
            <?php foreach ($errors as $error): ?>
                <p class="alert" role="alert"><?= esc($error) ?></p>
            <?php endforeach; ?>
        <?php endif; ?>

        <form class="panel form-panel" action="index.php" method="post">
            <input type="hidden" name="action" value="tag_update">
            <input type="hidden" name="id" value="<?= $tag['id'] ?>">
            <?= csrf_field(); ?>

            <label class="label" for="name">Name</label>
            <input class="field" id="name" type="text" name="name" placeholder="Design"
                   value="<?= esc($old['name'] ?? $tag['name']) ?>" maxlength="50" required>

            <div class="buttons">
                <button type="submit" class="btn primary">Save tag</button>
                <a class="btn secondary" href="index.php?action=tag_index">Cancel</a>
            </div>
        </form>
    </main>
</div>
</body>
</html>
