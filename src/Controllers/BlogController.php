<?php

use Database\Connection as Connection;
use Controllers\Auth as Auth;

class BlogController
{
    public function index()
    {
        $pdo = Connection::get()->connect();

        $sql = "SELECT * FROM posts ORDER BY created_at DESC";
        $stmt = $pdo->query($sql);

        $posts = $stmt->fetchAll();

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

        // Step 1: save to database
        $pdo = Connection::get()->connect();

        $title = $_POST['title'];
        $content = $_POST['content'];

        $sql = "INSERT INTO posts (title, content) VALUES (:title, :content) RETURNING id";
        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':title', $title);
        $stmt->bindValue(':content', $content);
        $stmt->execute();

        $id = (int) $stmt->fetchColumn();

        header("Location: index.php?action=blog_show&id=$id");
        exit;
    }

    public function show(int $id)
    {
        $pdo = Connection::get()->connect();

        $sql = "SELECT * FROM posts WHERE id = :id";
        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':id', $id);
        $stmt->execute();

        $post = $stmt->fetch();

        require '../views/blog/show.php';
    }

    public function edit(int $id)
    {
        Auth::requireLogin();

        $pdo = Connection::get()->connect();

        $sql = "SELECT * FROM posts WHERE id = :id";
        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':id', $id);
        $stmt->execute();

        $post = $stmt->fetch();

        require '../views/admin/edit.php';
    }

    public function update(int $id)
    {
        Auth::requireLogin();

        $pdo = Connection::get()->connect();

        $title = $_POST['title'];
        $content = $_POST['content'];

        $sql = "UPDATE posts SET title = :title, content = :content WHERE id = :id";
        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':title', $title);
        $stmt->bindValue(':content', $content);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        header("Location: index.php?action=blog_show&id=$id");
        exit;
    }

    public function destroy(int $id)
    {
        Auth::requireLogin();

        $pdo = Connection::get()->connect();

        $sql = "DELETE FROM posts WHERE id = :id";
        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':id', $id);
        $stmt->execute();

        header("Location: index.php?action=auth_show_posts");
        exit;
    }
}



