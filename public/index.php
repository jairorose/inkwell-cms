<?php

require __DIR__ . '/../src/Database/Connection.php';
require '../src/Controllers/BlogController.php';

$blogController = new BlogController();

$action = $_POST['action'] ?? $_GET['action'] ?? 'blog_index';

match ($action)
{
    'blog_index' => $blogController->index(),
    'blog_create' => $blogController->create(),
    'blog_store' => $blogController->store(),
    'blog_show' => $blogController->show((int)$_GET['id']),
    'blog_edit' => $blogController->edit((int)$_GET['id']),
    'blog_update' => $blogController->update((int)$_GET['id']),
    'blog_destroy' => $blogController->destroy((int)$_GET['id'])
}

?>

