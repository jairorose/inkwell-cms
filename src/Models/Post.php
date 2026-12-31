<?php

namespace Models;

use Database\Connection;
use PDOException;

class Post
{
    public function __construct(
        public int $id,
        public int $userId,
        public string $title,
        public string $slug,
        public string $content,
        public bool $published,
        public string $createdAt,
    ) {
    }

    /**
     * All published posts, newest first. When a tag is given, only posts
     * linked to that tag are returned.
     *
     * @return Post[]
     */
    public static function published(?string $tag = null): array
    {
        if ($tag === null || $tag === '')
        {
            $sql = "SELECT * FROM posts WHERE published = TRUE ORDER BY created_at DESC";
            $stmt = Connection::get()->query($sql);
        }
        else
        {
            $sql = "SELECT posts.*
                    FROM posts
                    JOIN posts_tags ON posts_tags.post_id = posts.id
                    JOIN tags ON tags.id = posts_tags.tag_id
                    WHERE posts.published = TRUE AND tags.name = :tag
                    ORDER BY posts.created_at DESC";
            $stmt = Connection::get()->prepare($sql);
            $stmt->bindValue(':tag', $tag);
            $stmt->execute();
        }

        return array_map([self::class, 'fromRow'], $stmt->fetchAll());
    }

    /**
     * Every post regardless of status, newest first (admin list).
     *
     * @return Post[]
     */
    public static function all(): array
    {
        $stmt = Connection::get()->query("SELECT * FROM posts ORDER BY created_at DESC");

        return array_map([self::class, 'fromRow'], $stmt->fetchAll());
    }

    public static function find(int $id): ?self
    {
        $stmt = Connection::get()->prepare("SELECT * FROM posts WHERE id = :id");
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch();

        return $row === false ? null : self::fromRow($row);
    }

    /**
     * Find a post only if it is published (used by the public detail page).
     */
    public static function findPublished(int $id): ?self
    {
        $sql = "SELECT * FROM posts WHERE id = :id AND published = TRUE";
        $stmt = Connection::get()->prepare($sql);
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch();

        return $row === false ? null : self::fromRow($row);
    }

    /**
     * Insert a new post with a unique slug and return it.
     * lastInsertId() works on both PostgreSQL and MySQL via PDO.
     */
    public static function create(int $userId, string $title, string $content, bool $published): self
    {
        $slug = self::uniqueSlug($title);

        $sql = "INSERT INTO posts (user_id, title, slug, content, published)
                VALUES (:user_id, :title, :slug, :content, :published)";
        $stmt = Connection::get()->prepare($sql);

        $stmt->bindValue(':user_id', $userId, \PDO::PARAM_INT);
        $stmt->bindValue(':title', $title);
        $stmt->bindValue(':slug', $slug);
        $stmt->bindValue(':content', $content);
        $stmt->bindValue(':published', $published, \PDO::PARAM_BOOL);
        $stmt->execute();

        return self::find((int) Connection::get()->lastInsertId());
    }

    /**
     * Post counts for the dashboard: ['total' => n, 'published' => n, 'draft' => n].
     */
    public static function counts(): array
    {
        $sql = "SELECT published, COUNT(*) AS post_count FROM posts GROUP BY published";
        $stmt = Connection::get()->query($sql);

        $counts = ['total' => 0, 'published' => 0, 'draft' => 0];

        foreach ($stmt->fetchAll() as $row)
        {
            $amount = (int) $row['post_count'];
            $counts['total'] += $amount;

            if ($row['published'])
            {
                $counts['published'] += $amount;
            }
            else
            {
                $counts['draft'] += $amount;
            }
        }

        return $counts;
    }

    public function update(string $title, string $content, bool $published): void
    {
        $sql = "UPDATE posts SET title = :title, content = :content, published = :published
                WHERE id = :id";
        $stmt = Connection::get()->prepare($sql);

        $stmt->bindValue(':title', $title);
        $stmt->bindValue(':content', $content);
        $stmt->bindValue(':published', $published, \PDO::PARAM_BOOL);
        $stmt->bindValue(':id', $this->id, \PDO::PARAM_INT);
        $stmt->execute();

        $this->title = $title;
        $this->content = $content;
        $this->published = $published;
    }

    public function delete(): void
    {
        $stmt = Connection::get()->prepare("DELETE FROM posts WHERE id = :id");
        $stmt->bindValue(':id', $this->id, \PDO::PARAM_INT);
        $stmt->execute();
    }

    /**
     * The ids of the tags linked to this post.
     *
     * @return int[]
     */
    public function tagIds(): array
    {
        $sql = "SELECT tag_id FROM posts_tags WHERE post_id = :post_id";
        $stmt = Connection::get()->prepare($sql);
        $stmt->bindValue(':post_id', $this->id, \PDO::PARAM_INT);
        $stmt->execute();

        return array_map('intval', $stmt->fetchAll(\PDO::FETCH_COLUMN));
    }

    /**
     * Replace the tags of this post with the submitted selection.
     * Runs in a transaction so a failed insert does not leave the post tagless.
     *
     * @param int[] $tagIds
     */
    public function setTags(array $tagIds): void
    {
        $tagIds = array_unique(array_map('intval', $tagIds));

        $pdo = Connection::get();
        $pdo->beginTransaction();

        try
        {
            $stmt = $pdo->prepare("DELETE FROM posts_tags WHERE post_id = :post_id");
            $stmt->bindValue(':post_id', $this->id, \PDO::PARAM_INT);
            $stmt->execute();

            $stmt = $pdo->prepare(
                "INSERT INTO posts_tags (post_id, tag_id) VALUES (:post_id, :tag_id)"
            );

            foreach ($tagIds as $tagId)
            {
                $stmt->bindValue(':post_id', $this->id, \PDO::PARAM_INT);
                $stmt->bindValue(':tag_id', $tagId, \PDO::PARAM_INT);
                $stmt->execute();
            }

            $pdo->commit();
        }
        catch (PDOException $e)
        {
            $pdo->rollBack();
            throw $e;
        }
    }

    /**
     * Turn a title into a URL-friendly slug that is unique among all posts.
     */
    public static function uniqueSlug(string $title, int $ignoreId = 0): string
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

        while (self::slugExists($slug, $ignoreId))
        {
            $slug = $base . '-' . $suffix;
            $suffix++;
        }

        return $slug;
    }

    /**
     * Whether another post already uses this slug.
     */
    private static function slugExists(string $slug, int $ignoreId = 0): bool
    {
        $sql = "SELECT COUNT(*) FROM posts WHERE slug = :slug AND id != :id";
        $stmt = Connection::get()->prepare($sql);
        $stmt->bindValue(':slug', $slug);
        $stmt->bindValue(':id', $ignoreId, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    private static function fromRow(array $row): self
    {
        return new self(
            (int) $row['id'],
            (int) $row['user_id'],
            (string) $row['title'],
            (string) $row['slug'],
            (string) $row['content'],
            (bool) $row['published'],
            (string) $row['created_at'],
        );
    }
}
