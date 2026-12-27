<?php
$pageTitle = 'Posts';
$activeMenu = 'posts';

require __DIR__ . '/../partials/header.php';
?>

<main class="content">
    <div class="page-head">
        <h1>Posts</h1>
        <a class="btn primary" href="index.php?action=blog_create">New post</a>
    </div>

    <div class="panel">
        <div class="row head"><span>Title</span><span>Date</span><span>Status</span></div>

        <?php foreach ($posts as $post): ?>
            <div class="row">
                <div>
                    <a class="title" href="index.php?action=blog_edit&id=<?= $post['id'] ?>">
                        <?= esc($post['title']) ?>
                    </a>
                    <div class="actions">
                        <a class="link" href="index.php?action=blog_edit&id=<?= $post['id'] ?>">Edit</a>
                        <a class="link" href="index.php?action=blog_show&id=<?= $post['id'] ?>">View</a>
                        <form class="delete-form" action="index.php" method="post"
                              data-confirm="Delete this post?">
                            <?= csrf_field(); ?>
                            <input type="hidden" name="action" value="blog_destroy">
                            <input type="hidden" name="id" value="<?= $post['id'] ?>">
                            <button type="submit" class="link red">Delete</button>
                        </form>
                    </div>
                </div>
                <span class="hide-small"><?= esc($post['created_at']) ?></span>
                <span class="badge <?= $post['published'] ? 'published' : 'draft' ?>">
                    <?= $post['published'] ? 'Live' : 'Draft' ?>
                </span>
            </div>
        <?php endforeach; ?>
    </div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
