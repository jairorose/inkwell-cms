<?php

use Database\Connection as Connection;

class LoginController
{
    public function loginForm()
    {
        require '../views/admin/login.php';
    }

    public function adminDashboard()
    {
        require '../views/admin/dashboard.php';
    }

    public function login()
    {
        //echo password_hash('wachtwoord', PASSWORD_ARGON2ID);

        $username = $_POST['username'];
        $password = $_POST['password'];

        $pdo = Connection::get()->connect();

        $sql = "SELECT * FROM users WHERE username = :username";
        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':username', $username);
        $stmt->execute();

        $dbUser = $stmt->fetch();

        if ($dbUser == null || !(password_verify($password, $dbUser['password_hash'])))
        {
            echo "Wrong credentials, click <a href='index.php?action=auth_login_form'>here to try again.</a>";
            exit;
        }

        //session_start();
        $_SESSION['user_id'] = $dbUser['id'];

        header('Location: index.php?action=auth_dashboard');
        exit;
    }

    public function logout()
    {
        $_SESSION = [];
        session_destroy();
        header('Location: index.php?action=auth_login_form');
        exit;
    }
}