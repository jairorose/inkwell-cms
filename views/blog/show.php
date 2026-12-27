<?php
$pageTitle = $post['title'];

require __DIR__ . '/../partials/header.php';
?>

<main class="public">
    <article class="article">
        <div class="kicker"><?= esc($post['created_at']) ?></div>
        <h1><?= esc($post['title']) ?></h1>
        <div class="cover c0"></div>
        <div class="post-content"><?= esc($post['content']) ?></div>
        <a href="index.php?action=blog_index">‹ All posts</a>
    </article>

<?php require __DIR__ . '/../partials/footer.php'; ?>
