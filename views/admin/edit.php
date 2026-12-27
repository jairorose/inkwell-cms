<?php
$pageTitle = 'Edit post';
$activeMenu = 'posts';

$errors = $_SESSION['errors'] ?? null;
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

require __DIR__ . '/../partials/header.php';
?>

<main class="content">
    <div class="page-head">
        <h1>Edit post</h1>
    </div>

    <?php if (isset($errors)): ?>
        <?php foreach ($errors as $error): ?>
            <p class="alert" role="alert"><?= esc($error) ?></p>
        <?php endforeach; ?>
    <?php endif; ?>

    <form class="edit-grid" action="index.php" method="post">
        <input type="hidden" name="action" value="blog_update">
        <input type="hidden" name="id" value="<?= $post['id'] ?>">
        <?= csrf_field(); ?>

        <section class="panel sheet">
            <input class="title-input" type="text" name="title" placeholder="Title" aria-label="Title"
                   value="<?= esc($old['title'] ?? $post['title']) ?>" required>
            <textarea class="content-input" name="content" placeholder="Start writing…" aria-label="Content" required><?= esc($old['content'] ?? $post['content']) ?></textarea>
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

    <form class="delete-post" method="post" action="index.php"
          onsubmit="return confirm('Delete this post?')">
        <input type="hidden" name="action" value="blog_destroy">
        <input type="hidden" name="id" value="<?= (int) $post['id'] ?>">
        <?= csrf_field(); ?>
        <button type="submit" class="btn danger">Delete</button>
    </form>

<?php require __DIR__ . '/../partials/footer.php'; ?>
