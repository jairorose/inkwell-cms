<?php

namespace Controllers;

class Auth
{
    public static function requireLogin(): void
    {
        if (!isset($_SESSION['user_id']))
        {
            header('Location: index.php?action=auth_login_form');
            exit;
        }
    }

    public static function requireGuest(): void
    {
        if (isset($_SESSION['user_id']))
        {
            header('Location: index.php?action=auth_dashboard');
            exit;
        }
    }
}