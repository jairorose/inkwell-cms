<?php
$pageTitle = 'Blog';

require __DIR__ . '/../partials/header.php';
?>

<main class="public">
    <div class="hero">
        <h1>Inkwell blog</h1>
        <p>About writing and other things.</p>
    </div>

    <nav class="filter" aria-label="Filter by tag">
        <a href="index.php"<?= $activeTag === '' ? ' aria-current="true"' : '' ?>>All</a>
        <?php foreach ($filterTags as $tag): ?>
            <a href="index.php?tag=<?= urlencode($tag['name']) ?>"<?= $activeTag === $tag['name'] ? ' aria-current="true"' : '' ?>><?= esc($tag['name']) ?></a>
        <?php endforeach; ?>
    </nav>

    <div class="grid">
        <?php if (empty($posts)): ?>
            <p class="empty"><?= $activeTag === '' ? 'No blogs to see here..' : 'No posts with this tag yet.' ?></p>
        <?php else: ?>
            <?php foreach ($posts as $post): ?>
                <a class="card" href="index.php?action=blog_show&id=<?= $post['id'] ?>">
                    <div class="cover c0"></div>
                    <div class="card-text">
                        <h2><?= esc($post['title']) ?></h2>
                        <p><?= esc(excerpt($post['content'])) ?></p>
                        <?php if (!empty($postTags[$post['id']])): ?>
                            <div class="tags">
                                <?php foreach ($postTags[$post['id']] as $name): ?>
                                    <span class="tag"><?= esc($name) ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
