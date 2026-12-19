<?php

use Database\Connection as Connection;
use Controllers\Auth as Auth;

class BlogController
{
    public function index()
    {
        try
        {
            $pdo = db();
            $sql = "SELECT * FROM posts WHERE published = TRUE ORDER BY created_at DESC";
            $stmt = $pdo->query($sql);

            $posts = $stmt->fetchAll();
        }
        catch (PDOException $e)
        {
            fail($e);
        }

        require '../views/blog/index.php';
    }

    public function create()
    {
        Auth::requireLogin();

        require '../views/admin/create.php';
    }

    public function store()
    {
        Auth::requireLogin();
        csrf_check();

        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $published = ($_POST['status'] ?? '') === 'published';

        $errors = null;

        if ($title === '')
        {
            $errors['title'] = 'Title is required.';
        }
        elseif (mb_strlen($title) > 255)
        {
            $errors['title'] = 'Title must be 255 characters or less.';
        }

        if ($content === '')
        {
            $errors['content'] = 'Content is required.';
        }

        if ($errors !== null)
        {
            $_SESSION['errors'] = $errors;
            $_SESSION['old']   = ['title' => $title, 'content' => $content];

            header('Location: index.php?action=blog_create');
            exit;
        }

        try
        {
            $pdo = db();

            $sql = "INSERT INTO posts (title, content, published) VALUES (:title, :content, :published) RETURNING id";
            $stmt = $pdo->prepare($sql);

            $stmt->bindValue(':title', $title);
            $stmt->bindValue(':content', $content);
            $stmt->bindValue(':published', $published, PDO::PARAM_BOOL);
            $stmt->execute();

            $id = (int) $stmt->fetchColumn();
        }
        catch (PDOException $e)
        {
            fail($e);
        }

        if ($published)
        {
            header("Location: index.php?action=blog_show&id=$id");
        }
        else
        {
            header('Location: index.php?action=auth_show_posts');
        }
        exit;
    }

    public function show(int $id)
    {
        try
        {
            $pdo = db();

            $sql = "SELECT * FROM posts WHERE id = :id AND published = TRUE";
            $stmt = $pdo->prepare($sql);

            $stmt->bindValue(':id', $id);
            $stmt->execute();

            $post = $stmt->fetch();
        }
        catch (PDOException $e)
        {
            fail($e);
        }

        if ($post === false) not_found();

        require '../views/blog/show.php';
    }

    public function edit(int $id)
    {
        Auth::requireLogin();

        try
        {
            $pdo = db();

            $sql = "SELECT * FROM posts WHERE id = :id";
            $stmt = $pdo->prepare($sql);

            $stmt->bindValue(':id', $id);
            $stmt->execute();

            $post = $stmt->fetch();
        }
        catch (PDOException $e)
        {
            fail($e);
        }

        if ($post === false)
        {
            not_found();
        }

        require '../views/admin/edit.php';
    }

    public function update(int $id)
    {
        Auth::requireLogin();
        csrf_check();

        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $published = ($_POST['status'] ?? '') === 'published';

        $errors = null;

        if ($title === '')
        {
            $errors['title'] = 'Title is required.';
        }
        elseif (mb_strlen($title) > 255)
        {
            $errors['title'] = 'Title must be 255 characters or less.';
        }

        if ($content === '')
        {
            $errors['content'] = 'Content is required.';
        }

        if ($errors !== null)
        {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = [ 'title' => $title, 'content' => $content ];

            header('Location: index.php?action=blog_create');
            exit;
        }

        try
        {
            $pdo = db();

            $sql = "UPDATE posts SET title = :title, content = :content, published = :published WHERE id = :id";
            $stmt = $pdo->prepare($sql);

            $stmt->bindValue(':title', $title);
            $stmt->bindValue(':content', $content);
            $stmt->bindValue(':published', $published, PDO::PARAM_BOOL);
            $stmt->bindValue(':id', $id);
            $stmt->execute();
        }
        catch (PDOException $e)
        {
            fail($e);
        }

        if ($published)
        {
            header("Location: index.php?action=blog_show&id=$id");
        }
        else
        {
            header('Location: index.php?action=auth_show_posts');
        }
        exit;
    }

    public function destroy(int $id)
    {
        Auth::requireLogin();
        csrf_check();

        try
        {
            $pdo = db();

            $sql = "DELETE FROM posts WHERE id = :id";
            $stmt = $pdo->prepare($sql);

            $stmt->bindValue(':id', $id);
            $stmt->execute();
        }
        catch (PDOException $e)
        {
            fail($e);
        }

        header("Location: index.php?action=auth_show_posts");
        exit;
    }
}



