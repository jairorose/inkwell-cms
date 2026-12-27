<?php

namespace Controllers;

use Models\Tag;
use PDOException;

class TagController
{
    public function index()
    {
        Auth::requireLogin();

        try
        {
            $tags = Tag::allWithPostCount();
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

        $errors = $this->validate($name);

        if ($errors !== null)
        {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = ['name' => $name];
            header('Location: index.php?action=tag_create');
            exit;
        }

        try
        {
            Tag::create($name);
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

        $errors = $this->validate($name, $id);

        if ($errors !== null)
        {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = ['name' => $name];
            header("Location: index.php?action=tag_edit&id=$id");
            exit;
        }

        try
        {
            $tag->rename($name);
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
            $tag = Tag::find($id);

            if ($tag === null)
            {
                not_found();
            }

            $tag->delete();
        }
        catch (PDOException $e)
        {
            fail($e);
        }

        header('Location: index.php?action=tag_index');
        exit;
    }

    /**
     * Validation rules shared by store() and update().
     *
     * @return array<string, string>|null
     */
    private function validate(string $name, int $exceptId = 0): ?array
    {
        $errors = null;

        if ($name === '')
        {
            $errors['name'] = 'Name is required.';
        }
        elseif (mb_strlen($name) > 50)
        {
            $errors['name'] = 'Name must be 50 characters or less.';
        }

        if ($errors === null && Tag::nameExists($name, $exceptId))
        {
            $errors['name'] = 'A tag with this name already exists.';
        }

        return $errors;
    }

    /**
     * Load a tag or stop with a 404 when it does not exist.
     */
    private function findTag(int $id): Tag
    {
        try
        {
            $tag = Tag::find($id);
        }
        catch (PDOException $e)
        {
            fail($e);
        }

        if ($tag === null)
        {
            not_found();
        }

        return $tag;
    }
}
