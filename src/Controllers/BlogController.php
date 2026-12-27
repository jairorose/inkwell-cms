<?php

namespace Controllers;

use Models\Post;
use Models\Tag;
use PDOException;

class BlogController
{
    public function index()
    {
        $activeTag = trim($_GET['tag'] ?? '');

        try
        {
            $filterTags = Tag::usedByPublishedPosts();
            $posts = Post::published($activeTag);
            $postTags = Tag::namesByPostId();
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
            $tags = Tag::all();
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

        $errors = $this->validate($title, $content);

        if ($errors !== null)
        {
            $_SESSION['errors'] = $errors;
            $_SESSION['old']   = ['title' => $title, 'content' => $content];

            header('Location: index.php?action=blog_create');
            exit;
        }

        try
        {
            $post = Post::create($_SESSION['user_id'], $title, $content, $published);
            $post->setTags($_POST['tags'] ?? []);
        }
        catch (PDOException $e)
        {
            fail($e);
        }

        if ($published)
        {
            header('Location: index.php?action=blog_show&id=' . $post->id);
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
            $post = Post::findPublished($id);
        }
        catch (PDOException $e)
        {
            fail($e);
        }

        if ($post === null)
        {
            not_found();
        }

        require __DIR__ . '/../../views/blog/show.php';
    }

    public function edit(int $id)
    {
        Auth::requireLogin();

        try
        {
            $post = Post::find($id);

            if ($post === null)
            {
                not_found();
            }

            $tags = Tag::all();
        }
        catch (PDOException $e)
        {
            fail($e);
        }

        $selectedTagIds = $post->tagIds();

        require __DIR__ . '/../../views/admin/edit.php';
    }

    public function update(int $id)
    {
        Auth::requireLogin();
        csrf_check();

        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $published = ($_POST['status'] ?? '') === 'published';

        $errors = $this->validate($title, $content);

        if ($errors !== null)
        {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = ['title' => $title, 'content' => $content];

            header("Location: index.php?action=blog_edit&id=$id");
            exit;
        }

        try
        {
            $post = Post::find($id);

            if ($post === null)
            {
                not_found();
            }

            $post->update($title, $content, $published);
            $post->setTags($_POST['tags'] ?? []);
        }
        catch (PDOException $e)
        {
            fail($e);
        }

        if ($published)
        {
            header('Location: index.php?action=blog_show&id=' . $post->id);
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
            $post = Post::find($id);

            if ($post === null)
            {
                not_found();
            }

            $post->delete();
        }
        catch (PDOException $e)
        {
            fail($e);
        }

        header('Location: index.php?action=auth_show_posts');
        exit;
    }

    /**
     * Validation rules shared by store() and update().
     *
     * @return array<string, string>|null
     */
    private function validate(string $title, string $content): ?array
    {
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

        return $errors;
    }
}
