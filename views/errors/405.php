<?php
$pageTitle = 'Method not allowed';

require __DIR__ . '/../partials/header.php';
?>

<main class="public">
    <div class="hero">
        <h1>Method not allowed</h1>
        <p>This action can only be used by sending a form.</p>
        <p><a href="index.php?action=blog_index">Back to the blog</a></p>
    </div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
