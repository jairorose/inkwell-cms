<?php
$pageTitle = 'Dashboard';
$activeMenu = 'dashboard';

require __DIR__ . '/../partials/header.php';
?>

<main class="content">
    <div class="page-head">
        <h1>Dashboard</h1>
        <a class="btn primary" href="index.php?action=blog_create">New post</a>
    </div>

    <div class="stats">
        <div class="panel stat"><strong><?= $postCount ?></strong><span>Posts</span></div>
        <div class="panel stat"><strong><?= $publishedCount ?></strong><span>Published</span></div>
        <div class="panel stat"><strong><?= $draftCount ?></strong><span>Drafts</span></div>
        <div class="panel stat"><strong><?= $tagCount ?></strong><span>Tags</span></div>
    </div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
