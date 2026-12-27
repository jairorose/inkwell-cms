<?php

namespace Controllers;

use Controllers\Auth as Auth;
use PDO;
use PDOException;

class TagController
{
    public function index()
    {
        Auth::requireLogin();

        try
        {
            $pdo = db();
            $sql = "SELECT tags.*, COUNT(posts_tags.post_id) AS post_count
                    FROM tags
                    LEFT JOIN posts_tags ON posts_tags.tag_id = tags.id
                    GROUP BY tags.id
                    ORDER BY tags.name";
            $stmt = $pdo->query($sql);
            $tags = $stmt->fetchAll();
        }
        catch (PDOException $e)
        {
            fail($e);
        }

        require __DIR__ . '/../../views/admin/tags.php';
    }

    public function create()
    {
        Auth::requireLogin();

        require __DIR__ . '/../../views/admin/tag_create.php';
    }

    public function store()
    {
        Auth::requireLogin();
        csrf_check();

        $name = trim($_POST['name'] ?? '');

        $errors = null;

        if ($name === '')
        {
            $errors['name'] = 'Name is required.';
        }
        elseif (mb_strlen($name) > 50)
        {
            $errors['name'] = 'Name must be 50 characters or less.';
        }

        if ($errors === null && $this->nameExists($name))
        {
            $errors['name'] = 'A tag with this name already exists.';
        }

        if ($errors !== null)
        {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = ['name' => $name];
            header('Location: index.php?action=tag_create');
            exit;
        }

        try
        {
            $pdo = db();
            $sql = "INSERT INTO tags (name) VALUES (:name)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':name', $name);
            $stmt->execute();
        }
        catch (PDOException $e)
        {
            fail($e);
        }

        header('Location: index.php?action=tag_index');
        exit;
    }

    public function edit(int $id)
    {
        Auth::requireLogin();

        $tag = $this->findTag($id);

        require __DIR__ . '/../../views/admin/tag_edit.php';
    }

    public function update(int $id)
    {
        Auth::requireLogin();
        csrf_check();

        $tag = $this->findTag($id);

        $name = trim($_POST['name'] ?? '');

        $errors = null;

        if ($name === '')
        {
            $errors['name'] = 'Name is required.';
        }
        elseif (mb_strlen($name) > 50)
        {
            $errors['name'] = 'Name must be 50 characters or less.';
        }

        if ($errors === null && $this->nameExists($name, $id))
        {
            $errors['name'] = 'A tag with this name already exists.';
        }

        if ($errors !== null)
        {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = ['name' => $name];
            header("Location: index.php?action=tag_edit&id=$id");
            exit;
        }

        try
        {
            $pdo = db();
            $sql = "UPDATE tags SET name = :name WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':name', $name);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
        }
        catch (PDOException $e)
        {
            fail($e);
        }

        header('Location: index.php?action=tag_index');
        exit;
    }

    public function destroy(int $id)
    {
        Auth::requireLogin();
        csrf_check();

        try
        {
            $pdo = db();
            $sql = "DELETE FROM tags WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
        }
        catch (PDOException $e)
        {
            fail($e);
        }

        header('Location: index.php?action=tag_index');
        exit;
    }

    private function findTag(int $id)
    {
        try
        {
            $pdo = db();
            $sql = "SELECT * FROM tags WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $tag = $stmt->fetch();
        }
        catch (PDOException $e)
        {
            fail($e);
        }

        if ($tag === false)
        {
            not_found();
        }

        return $tag;
    }

    private function nameExists(string $name, int $exceptId = 0)
    {
        try
        {
            $pdo = db();
            $sql = "SELECT COUNT(*) FROM tags WHERE name = :name AND id != :except_id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':name', $name);
            $stmt->bindValue(':except_id', $exceptId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchColumn() > 0;
        }
        catch (PDOException $e)
        {
            fail($e);
        }
    }

}