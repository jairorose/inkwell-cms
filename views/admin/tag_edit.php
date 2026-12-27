<?php $errors = $_SESSION['errors'] ?? null; ?>
<?php $old = $_SESSION['old'] ?? []; ?>
<?php unset($_SESSION['errors'], $_SESSION['old']); ?>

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

<div class="panel box">
    <h1>New tag</h1>

    <?php if (isset($errors)): ?>
        <?php foreach ($errors as $error): ?>
            <p class="error"><?= esc($error) ?></p>
        <?php endforeach; ?>
    <?php endif; ?>

    <form method="POST" action="index.php?action=tag_store">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="tag_store">

        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="<?= esc($old['name'] ?? '') ?>" maxlength="50" required>

        <button type="submit">Save</button>
    </form>
</div>