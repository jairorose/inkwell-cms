<?php
$pageTitle = 'Tags';
$activeMenu = 'tags';

$errors = $_SESSION['errors'] ?? null;
unset($_SESSION['errors']);

require __DIR__ . '/../partials/header.php';
?>

<main class="content">
    <div class="page-head">
        <h1>Tags</h1>
        <a class="btn primary" href="index.php?action=tag_create">New tag</a>
    </div>

    <?php if (isset($errors)): ?>
        <?php foreach ($errors as $error): ?>
            <p class="alert" role="alert"><?= esc($error) ?></p>
        <?php endforeach; ?>
    <?php endif; ?>

    <div class="panel">
        <div class="row head tags-row">
            <span>Name</span>
            <span>Posts</span>
        </div>

        <?php foreach ($tags as $tag): ?>
            <div class="row tags-row">
                <div>
                    <a class="title" href="index.php?action=tag_edit&id=<?= $tag['id'] ?>"><?= esc($tag['name']) ?></a>
                    <div class="actions">
                        <a class="link" href="index.php?action=tag_edit&id=<?= $tag['id'] ?>">Edit</a>
                        <form class="delete-form" action="index.php" method="post"
                              data-confirm="Delete this tag?">
                            <?= csrf_field(); ?>
                            <input type="hidden" name="action" value="tag_destroy">
                            <input type="hidden" name="id" value="<?= $tag['id'] ?>">
                            <button type="submit" class="link red">Delete</button>
                        </form>
                    </div>
                </div>
                <span><?= $tag['post_count'] ?></span>
            </div>
        <?php endforeach; ?>

        <?php if (empty($tags)): ?>
            <div class="row tags-row">
                <div><p class="help">No tags yet.</p></div>
                <span></span>
            </div>
        <?php endif; ?>
    </div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
