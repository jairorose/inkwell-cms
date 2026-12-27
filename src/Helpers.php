<?php

/**
 * Escape a value for safe output in HTML.
 */
function esc(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Get the session CSRF token
 */
function csrf_token(): string
{
    $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

    return $_SESSION['csrf_token'];
}

/**
 * Generate a hidden input field for POST forms.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . esc(csrf_token()) . '">';
}

/**
 * Reject the request when the submitted CSRF token is missing or wrong.
 */
function csrf_check(): void
{
    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token))
    {
        http_response_code(403);
        exit('Invalid CSRF token.');
    }
}

/**
 * Log exception on the server and send the user to a generic error page.
 */
function fail(Throwable $e): never
{
    error_log((string) $e);

    http_response_code(500);
    require __DIR__ . '/../views/errors/500.php';
    exit;
}

/**
 * Send 404 a response and page then stops.
 */
function not_found(): never
{
    http_response_code(404);
    require __DIR__ . '/../views/errors/404.php';
    exit;
}

/**
 * Send 405 a response and page then stops.
 * Used when a state-changing action is opened with a GET request.
 */
function method_not_allowed(): never
{
    http_response_code(405);
    header('Allow: POST');
    require __DIR__ . '/../views/errors/405.php';
    exit;
}

/**
 * Shorten a post's content to a short teaser for the blog overview.
 */
function excerpt(string $content, int $maxLength = 100): string
{
    $text = trim(preg_replace('/\s+/', ' ', $content));

    if (mb_strlen($text) <= $maxLength)
    {
        return $text;
    }

    $short = mb_substr($text, 0, $maxLength);
    $lastSpace = mb_strrpos($short, ' ');

    if ($lastSpace !== false)
    {
        $short = mb_substr($short, 0, $lastSpace);
    }

    return $short . '…';
}

/**
 * Log the user out when they have been inactive for too long.
 */
function session_enforce_timeout(): void
{
    $timeout = 30 * 60; // 30 minutes

    if (isset($_SESSION['user_id']) && isset($_SESSION['last_activity'])
        && time() - $_SESSION['last_activity'] > $timeout)
    {
        $_SESSION = [];
        session_destroy();
        session_start();

        return;
    }

    if (isset($_SESSION['user_id']))
    {
        $_SESSION['last_activity'] = time();
    }
}
