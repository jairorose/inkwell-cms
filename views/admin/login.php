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
    <title>Log in - Ink</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/components.css">
    <link rel="stylesheet" href="css/public.css">
</head>
<body>
<header class="topbar">
    <nav class="topbar-inner" aria-label="Main">
        <a class="brand" href="index.php">Inkwell</a>
        <a href="index.php">Blog</a>
        <a href="index.php?action=auth_login_form">Log in</a>
    </nav>
</header>

<main>
    <form class="login" action="index.php" method="post">
        <input type="hidden" name="action" value="auth_login">
        <?= csrf_field(); ?>

        <h1>Log in to Inkwell</h1>
            <?php if (isset($errors)): ?>
                <?php foreach($errors as $error): ?>
                    <p class="alert" role="alert"><?= esc($error) ?></p>
                <?php endforeach; ?>
            <?php endif; ?>
        <input class="field" type="text" name="username" value="<?= esc($old['username'] ?? '') ?>" placeholder="Username" aria-label="Username" autocomplete="username" required>
        <input class="field" type="password" name="password" placeholder="Password" aria-label="Password" autocomplete="current-password" required>
        <button type="submit" class="btn primary">Log in</button>
    </form>
</main>
</body>
</html>
