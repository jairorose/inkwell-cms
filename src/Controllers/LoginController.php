<?php

namespace Controllers;

use PDOException;

class LoginController
{
    private const MAX_ATTEMPTS = 5;
    private const LOCK_SECONDS = 300; // 5 minutes

    public function loginForm()
    {
        Auth::requireGuest();

        require __DIR__ . '/../../views/admin/login.php';
    }

    public function adminDashboard()
    {
        Auth::requireLogin();

        try
        {
            $pdo = db();

            $sql = "SELECT published, COUNT(*) AS post_count FROM posts GROUP BY published";
            $stmt = $pdo->query($sql);

            $postCount = 0;
            $publishedCount = 0;
            $draftCount = 0;

            foreach ($stmt->fetchAll() as $row)
            {
                $postCount += (int) $row['post_count'];

                if ($row['published'])
                {
                    $publishedCount = (int) $row['post_count'];
                }
                else
                {
                    $draftCount = (int) $row['post_count'];
                }
            }

            $sql = "SELECT COUNT(*) FROM tags";
            $stmt = $pdo->query($sql);

            $tagCount = (int) $stmt->fetchColumn();
        }
        catch (PDOException $e)
        {
            fail($e);
        }

        require __DIR__ . '/../../views/admin/dashboard.php';
    }

    public function showPosts()
    {
        Auth::requireLogin();

        try
        {
            $pdo = db();

            $sql = "SELECT * FROM posts ORDER BY created_at DESC";
            $stmt = $pdo->query($sql);

            $posts = $stmt->fetchAll();
        }
        catch (PDOException $e)
        {
            fail($e);
        }

        require __DIR__ . '/../../views/admin/posts.php';
    }

    public function login()
    {
        Auth::requireGuest();
        csrf_check();

        if ($this->isLockedOut())
        {
            $_SESSION['errors'] = ['Too many failed attempts. Please try again in a few minutes.'];
            header('Location: index.php?action=auth_login_form');
            exit;
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $_SESSION['old'] = [ 'username' => $username ]; // For when credentials are incorrect

        if ($username === '' || $password === '')
        {
            $this->registerFailedAttempt();
            $_SESSION['errors'] = [ 'Incorrect username or password.' ];
            header('Location: index.php?action=auth_login_form');
            exit;
        }

        try
        {
            $pdo = db();

            $sql = "SELECT * FROM users WHERE username = :username";
            $stmt = $pdo->prepare($sql);

            $stmt->bindValue(':username', $username);
            $stmt->execute();

            $dbUser = $stmt->fetch();
        }
        catch (PDOException $e)
        {
            fail($e);
        }

        if ($dbUser == null || !(password_verify($password, $dbUser['password_hash'])))
        {
            $this->registerFailedAttempt();
            $_SESSION['errors'] = ["Incorrect username or password."];
            header('Location: index.php?action=auth_login_form');
            exit;
        }

        unset($_SESSION['login_attempts'], $_SESSION['login_locked_until']);

        session_regenerate_id(true);

        $_SESSION['user_id'] = $dbUser['id'];
        $_SESSION['user_id'] = $dbUser['id'];
        $_SESSION['last_activity'] = time();

        header('Location: index.php?action=auth_dashboard');
        exit;
    }

    public function logout()
    {
        Auth::requireLogin();
        csrf_check();

        $_SESSION = [];
        session_destroy();
        header('Location: index.php?action=auth_login_form');
        exit;
    }

    private function isLockedOut(): bool
    {
        if (!isset($_SESSION['login_locked_until']))
        {
            return false;
        }

        if (time() < $_SESSION['login_locked_until'])
        {
            return true;
        }

        // The lock has expired, so start counting from zero again.
        unset($_SESSION['login_locked_until']);
        $_SESSION['login_attempts'] = 0;

        return false;
    }

    private function registerFailedAttempt(): void
    {
        $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;

        if ($_SESSION['login_attempts'] >= self::MAX_ATTEMPTS)
        {
            $_SESSION['login_locked_until'] = time() + self::LOCK_SECONDS;
        }
    }
}