<?php

use Controllers\BlogController;
use Controllers\LoginController;
use Controllers\TagController;

// Never show PHP errors on screen; log them server-side instead.
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);

session_start();

require __DIR__ . '/../src/Helpers.php';

// PSR-4-style autoloader: Models\Post -> src/Models/Post.php,
// Controllers\BlogController -> src/Controllers/BlogController.php, etc.
spl_autoload_register(function (string $class): void
{
    $file = __DIR__ . '/../src/' . str_replace('\\', '/', $class) . '.php';

    if (is_file($file))
    {
        require $file;
    }
});

session_enforce_timeout();

$blog = new BlogController();
$auth = new LoginController();
$tag = new TagController();

$action = $_POST['action'] ?? $_GET['action'] ?? 'blog_index';
$id = $_POST['id'] ?? $_GET['id'] ?? null;

// These actions change data, so they are only allowed as a POST request.
$postOnlyActions = [
    'blog_store',
    'blog_update',
    'blog_destroy',
    'auth_login',
    'auth_logout',
    'tag_store',
    'tag_update',
    'tag_destroy',
];

if (in_array($action, $postOnlyActions, true) && $_SERVER['REQUEST_METHOD'] !== 'POST')
{
    method_not_allowed();
}

try
{
    match ($action)
    {
        'blog_index' => $blog->index(),
        'blog_create' => $blog->create(),
        'blog_store' => $blog->store(),
        'blog_show' => $blog->show((int)$id),
        'blog_edit' => $blog->edit((int)$id),
        'blog_update' => $blog->update((int)$id),
        'blog_destroy' => $blog->destroy((int)$id),
        'auth_login_form' => $auth->loginForm(),
        'auth_dashboard' => $auth->adminDashboard(),
        'auth_show_posts' => $auth->showPosts(),
        'auth_login' => $auth->login(),
        'auth_logout' => $auth->logout(),
        'tag_index' => $tag->index(),
        'tag_create' => $tag->create(),
        'tag_store' => $tag->store(),
        'tag_edit' => $tag->edit((int)$id),
        'tag_update' => $tag->update((int)$id),
        'tag_destroy' => $tag->destroy((int)$id),
        default => $blog->index()
    };
}
catch (Throwable $e)
{
    fail($e);
}
