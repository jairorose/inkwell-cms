<?php

require __DIR__ . '/../src/Database/Connection.php';
require '../src/Controllers/BlogController.php';

$blogController = new BlogController();

$action = $_POST['action'] ?? $_GET['action'] ?? 'blog_index';
$id = $_POST['id'] ?? $_GET['id'] ?? null;

match ($action)
{
    'blog_index' => $blogController->index(),
    'blog_create' => $blogController->create(),
    'blog_store' => $blogController->store(),
    'blog_show' => $blogController->show((int)$id),
    'blog_edit' => $blogController->edit((int)$id),
    'blog_update' => $blogController->update((int)$id),
    'blog_destroy' => $blogController->destroy((int)$id)
}

?>

