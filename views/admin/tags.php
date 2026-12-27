<?php $errors = $_SESSION['errors'] ?? null; ?>
<?php unset($_SESSION['errors']); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>Tags - Inkwell</title>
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
        <a href="index.php?action=auth_show_posts">Posts</a>
        <a href="index.php?action=blog_create">New post</a>
        <a href="index.php?action=tag_index" class="active" aria-current="page">Tags</a>
    </nav>

    <main class="content">
        <div class="page-head">
            <h1>Tags</h1>
            <a class="btn primary" href="index.php?action=tag_create">New tag</a>
        </div>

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
                            <form class="delete-form" action="index.php?action=tag_destroy" method="post"
                                  onsubmit="return confirm('Delete this post?')">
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
                    <span class="hide-small"></span>
                    <span></span>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>
</body>
</html>