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
    return \Database\Connection::get();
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
 * Get the ids of the tags attached to a post.
 */
function post_tag_ids(int $postId): array
{
    try
    {
        $pdo = db();
        $sql = "SELECT tag_id FROM posts_tags WHERE post_id = :post_id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':post_id', $postId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    catch (PDOException $e)
    {
        fail($e);
    }
}

/**
 * Replace the tags of a post with the submitted selection.
 */
function save_post_tags(int $postId, array $tagIds): void
{
    $tagIds = array_unique(array_map('intval', $tagIds));

    $pdo = db();
    $pdo->beginTransaction();

    try
    {
        $sql = "DELETE FROM posts_tags WHERE post_id = :post_id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':post_id', $postId, PDO::PARAM_INT);
        $stmt->execute();

        $sql = "INSERT INTO posts_tags (post_id, tag_id) VALUES (:post_id, :tag_id)";
        $stmt = $pdo->prepare($sql);

        foreach ($tagIds as $tagId)
        {
            $stmt->bindValue(':post_id', $postId, PDO::PARAM_INT);
            $stmt->bindValue(':tag_id', $tagId, PDO::PARAM_INT);
            $stmt->execute();
        }

        $pdo->commit();
    }
    catch (PDOException $e)
    {
        $pdo->rollBack();
        fail($e);
    }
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
 * Turn a title into a URL-friendly slug.
 */
function unique_slug(string $title, int $ignoreId = 0): string
{
    $base = strtolower(trim($title));
    $base = trim(preg_replace('/[^a-z0-9]+/', '-', $base), '-');
    $base = substr($base, 0, 200);

    if ($base === '')
    {
        $base = 'post';
    }

    $slug = $base;
    $suffix = 2;

    while (slug_exists($slug, $ignoreId))
    {
        $slug = $base . '-' . $suffix;
        $suffix++;
    }

    return $slug;
}

/**
 * Check whether another post already uses this slug.
 */
function slug_exists(string $slug, int $ignoreId = 0): bool
{
    try
    {
        $pdo = db();
        $sql = "SELECT COUNT(*) FROM posts WHERE slug = :slug AND id != :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':slug', $slug);
        $stmt->bindValue(':id', $ignoreId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }
    catch (PDOException $e)
    {
        fail($e);
    }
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
