<?php
$pageTitle = 'Edit tag';
$activeMenu = 'tags';

$errors = $_SESSION['errors'] ?? null;
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

require __DIR__ . '/../partials/header.php';
?>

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

<?php require __DIR__ . '/../partials/footer.php'; ?>
