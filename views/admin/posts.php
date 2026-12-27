<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>Posts - Inkwell</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/components.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
<!-- PHP: check the session here, then include the admin header and menu -->
<header class="topbar wide">
    <nav class="topbar-inner" aria-label="Main">
        <a class="brand" href="index.php?action=auth_dashboard">Inkwell Admin</a>
        <a href="index.php">View site</a>
        <form class="inline-form" action="index.php" method="post">
            <input type="hidden" name="action" value="auth_logout">
            <?= csrf_field(); ?>
            <button type="submit" class="link">Log out</button>
        </form>
    </nav>
</header>

<div class="admin">
    <nav class="menu" aria-label="Admin">
        <a href="index.php?action=auth_dashboard">Dashboard</a>
        <a href="index.php?action=auth_dashboard" class="active" aria-current="page">Posts</a>
        <a href="index.php?action=blog_create">New post</a>
        <a href="index.php?action=tag_index">Tags</a>
    </nav>

    <main class="content">
        <div class="page-head">
            <h1>Posts</h1>
            <a class="btn primary" href="index.php?action=blog_create">New post</a>
        </div>

        <div class="panel">
            <div class="row head"><span>Title</span><!--<span>Category</span>--><span>Date</span><span>Status</span></div>

                <?php foreach ($posts as $post): ?>
                    <div class="row">
                        <div>
                            <a class="title" href="index.php?action=blog_edit&id=<?= $post['id'] ?>">
                                <?= esc($post['title']) ?>
                            </a>
                            <div class="actions">
                                <a class="link" href="index.php?action=blog_edit&id=<?= $post['id'] ?>">Edit</a>
                                <a class="link" href="index.php?action=blog_show&id=<?= $post['id'] ?>">View</a>
                                <form class="delete-form" action="index.php?action=blog_destroy&id=<?= $post['id'] ?>"
                                      method="post" onsubmit="return confirm('Delete this post?')">
                                    <?= csrf_field(); ?>
                                    <input type="hidden" name="id" value="<?= $post['id'] ?>">
                                    <button type="submit" class="link red">Delete</button>
                                </form>
                            </div>
                            <!-- <div class="tags">
                                <span class="tag">Design</span>
                                <span class="tag">Minimalism</span>
                            </div> -->
                        </div>
                        <!-- <span class="hide-small">Design</span> -->
                        <span class="hide-small"><?= esc($post['created_at']) ?></span>
                        <span class="badge <?= $post['published'] ? 'published' : 'draft' ?>">
                            <?= $post['published'] ? 'Live' : 'Draft' ?>
                        </span>
                    </div>
                <?php endforeach; ?>
        </div>
    </main>
</div>
</body>
</html>
