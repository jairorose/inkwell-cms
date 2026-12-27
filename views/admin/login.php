<?php
$pageTitle = 'Log in';

$errors = $_SESSION['errors'] ?? null;
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

require __DIR__ . '/../partials/header.php';
?>

<main>
    <form class="login" action="index.php" method="post">
        <input type="hidden" name="action" value="auth_login">
        <?= csrf_field(); ?>

        <h1>Log in to Inkwell</h1>

        <?php if (isset($errors)): ?>
            <?php foreach ($errors as $error): ?>
                <p class="alert" role="alert"><?= esc($error) ?></p>
            <?php endforeach; ?>
        <?php endif; ?>

        <input class="field" type="text" name="username" value="<?= esc($old['username'] ?? '') ?>" placeholder="Username" aria-label="Username" autocomplete="username" required>
        <input class="field" type="password" name="password" placeholder="Password" aria-label="Password" autocomplete="current-password" required>
        <button type="submit" class="btn primary">Log in</button>
    </form>

<?php require __DIR__ . '/../partials/footer.php'; ?>
