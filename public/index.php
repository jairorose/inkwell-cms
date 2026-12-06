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
    'blog_edit' => $blogController->edit(),
    'blog_update' => $blogController->update(),
    'blog_destroy' => $blogController->destroy()
}

?>

