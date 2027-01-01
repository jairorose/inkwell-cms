<?php
$pageTitle = $post->title;

require __DIR__ . '/../partials/header.php';
?>

<main class="public">
    <?php if (isset($_SESSION['user_id'])): ?>
        <div class="admin-bar">
            <a href="index.php?action=blog_edit&id=<?= $post->id ?>">Edit this post</a>
        </div>
    <?php endif; ?>
    <article class="article <?= isset($_SESSION['user_id']) ? 'article-admin' : '' ?>">
        <div class="kicker"><?= esc($post->createdAt) ?></div>
        <h1><?= esc($post->title) ?></h1>
        <div class="cover c0"></div>
        <div class="post-content"><?= esc($post->content) ?></div>
        <a href="index.php?action=blog_index">‹ All posts</a>
    </article>

<?php require __DIR__ . '/../partials/footer.php'; ?>
