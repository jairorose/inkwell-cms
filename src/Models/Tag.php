<?php

namespace Models;

use Database\Connection;

class Tag
{
    public function __construct(
        public int $id,
        public string $name,
        public string $createdAt,
        public ?int $postCount = null,
    ) {
    }

    /**
     * Every tag, ordered by name.
     *
     * @return Tag[]
     */
    public static function all(): array
    {
        $stmt = Connection::get()->query("SELECT * FROM tags ORDER BY name");

        return array_map([self::class, 'fromRow'], $stmt->fetchAll());
    }

    /**
     * Every tag with the number of posts that use it.
     *
     * @return Tag[]
     */
    public static function allWithPostCount(): array
    {
        $sql = "SELECT tags.*, COUNT(posts_tags.post_id) AS post_count
                FROM tags
                LEFT JOIN posts_tags ON posts_tags.tag_id = tags.id
                GROUP BY tags.id
                ORDER BY tags.name";

        $stmt = Connection::get()->query($sql);

        return array_map([self::class, 'fromRow'], $stmt->fetchAll());
    }

    /**
     * The tags that are actually used on at least one published post.
     *
     * @return Tag[]
     */
    public static function usedByPublishedPosts(): array
    {
        $sql = "SELECT DISTINCT tags.id, tags.name, tags.created_at
                FROM tags
                JOIN posts_tags ON posts_tags.tag_id = tags.id
                JOIN posts ON posts.id = posts_tags.post_id
                WHERE posts.published = TRUE
                ORDER BY tags.name";

        $stmt = Connection::get()->query($sql);

        return array_map([self::class, 'fromRow'], $stmt->fetchAll());
    }

    /**
     * Group tag names by post id: [post_id => ['name', ...]].
     *
     * @return array<int, string[]>
     */
    public static function namesByPostId(): array
    {
        $sql = "SELECT posts_tags.post_id, tags.name
                FROM posts_tags
                JOIN tags ON tags.id = posts_tags.tag_id
                ORDER BY tags.name";

        $stmt = Connection::get()->query($sql);

        $result = [];

        foreach ($stmt->fetchAll() as $row) {
            $result[(int) $row['post_id']][] = $row['name'];
        }

        return $result;
    }

    public static function find(int $id): ?self
    {
        $stmt = Connection::get()->prepare("SELECT * FROM tags WHERE id = :id");
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch();

        return $row === false ? null : self::fromRow($row);
    }

    /**
     * Insert a new tag and return it with its generated id.
     * lastInsertId() works on both PostgreSQL and MySQL via PDO.
     */
    public static function create(string $name): self
    {
        $stmt = Connection::get()->prepare(
            "INSERT INTO tags (name) VALUES (:name)"
        );
        $stmt->bindValue(':name', $name);
        $stmt->execute();

        return self::find((int) Connection::get()->lastInsertId());
    }

    public static function count(): int
    {
        return (int) Connection::get()->query("SELECT COUNT(*) FROM tags")->fetchColumn();
    }

    /**
     * Whether another tag already uses this name.
     */
    public static function nameExists(string $name, int $exceptId = 0): bool
    {
        $sql = "SELECT COUNT(*) FROM tags WHERE name = :name AND id != :except_id";
        $stmt = Connection::get()->prepare($sql);
        $stmt->bindValue(':name', $name);
        $stmt->bindValue(':except_id', $exceptId, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    public function rename(string $name): void
    {
        $stmt = Connection::get()->prepare("UPDATE tags SET name = :name WHERE id = :id");
        $stmt->bindValue(':name', $name);
        $stmt->bindValue(':id', $this->id, \PDO::PARAM_INT);
        $stmt->execute();

        $this->name = $name;
    }

    public function delete(): void
    {
        $stmt = Connection::get()->prepare("DELETE FROM tags WHERE id = :id");
        $stmt->bindValue(':id', $this->id, \PDO::PARAM_INT);
        $stmt->execute();
    }

    private static function fromRow(array $row): self
    {
        return new self(
            (int) $row['id'],
            (string) $row['name'],
            (string) $row['created_at'],
            isset($row['post_count']) ? (int) $row['post_count'] : null,
        );
    }
}
