<?php

namespace Controllers;

use PDO;
use PDOException;

class BlogController
{
    public function index()
    {
        $activeTag = trim($_GET['tag'] ?? '');

        try
        {
            $pdo = db();

            $sql = "SELECT DISTINCT tags.id, tags.name
                FROM tags
                JOIN posts_tags ON posts_tags.tag_id = tags.id
                JOIN posts ON posts.id = posts_tags.post_id
                WHERE posts.published = TRUE
                ORDER BY tags.name";
            $stmt = $pdo->query($sql);
            $filterTags = $stmt->fetchAll();

            if ($activeTag === '')
            {
                $sql = "SELECT * FROM posts WHERE published = TRUE ORDER BY created_at DESC";
                $stmt = $pdo->query($sql);
            }
            else
            {
                $sql = "SELECT posts.*
                    FROM posts
                    JOIN posts_tags ON posts_tags.post_id = posts.id
                    JOIN tags ON tags.id = posts_tags.tag_id
                    WHERE posts.published = TRUE AND tags.name = :tag
                    ORDER BY posts.created_at DESC";
                $stmt = $pdo->prepare($sql);
                $stmt->bindValue(':tag', $activeTag);
                $stmt->execute();
            }
            $posts = $stmt->fetchAll();

            $sql = "SELECT posts_tags.post_id, tags.name
                FROM posts_tags
                JOIN tags ON tags.id = posts_tags.tag_id
                ORDER BY tags.name";
            $stmt = $pdo->query($sql);

            $postTags = [];

            foreach ($stmt->fetchAll() as $row)
            {
                $postTags[$row['post_id']][] = $row['name'];
            }
        }
        catch (PDOException $e)
        {
            fail($e);
        }

        require __DIR__ . '/../../views/blog/index.php';
    }

    public function create()
    {
        Auth::requireLogin();

        try
        {
            $pdo = db();
            $sql = "SELECT * FROM tags ORDER BY name";
            $stmt = $pdo->query($sql);
            $tags = $stmt->fetchAll();
        }
        catch (PDOException $e)
        {
            fail($e);
        }

        require __DIR__ . '/../../views/admin/create.php';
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
            $slug = unique_slug($title);

            $sql = "INSERT INTO posts (user_id, title, slug, content, published)
        VALUES (:user_id, :title, :slug, :content, :published) RETURNING id";
            $stmt = $pdo->prepare($sql);

            $stmt->bindValue(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);
            $stmt->bindValue(':title', $title);
            $stmt->bindValue(':slug', $slug);
            $stmt->bindValue(':content', $content);
            $stmt->bindValue(':published', $published, PDO::PARAM_BOOL);
            $stmt->execute();

            $id = (int) $stmt->fetchColumn();

            save_post_tags($id, $_POST['tags'] ?? []);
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

        require __DIR__ . '/../../views/blog/show.php';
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

        try
        {
            $pdo = db();
            $sql = "SELECT * FROM tags ORDER BY name";
            $stmt = $pdo->query($sql);
            $tags = $stmt->fetchAll();
        }
        catch (PDOException $e)
        {
            fail($e);
        }

        $selectedTagIds = post_tag_ids($id);

        require __DIR__ . '/../../views/admin/edit.php';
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

            save_post_tags($id, $_POST['tags'] ?? []);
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



