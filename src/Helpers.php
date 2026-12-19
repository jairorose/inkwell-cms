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
 * Shared PDO connection.
 */
function db(): PDO
{
    return \Database\Connection::get()->connect();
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

