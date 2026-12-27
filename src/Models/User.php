<?php

namespace Models;

use Database\Connection;

class User
{
    public function __construct(
        public int $id,
        public string $username,
        public string $passwordHash,
    ) {
    }

    /**
     * Look up a user by their username, or null when no such user exists.
     */
    public static function findByUsername(string $username): ?self
    {
        $stmt = Connection::get()->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->bindValue(':username', $username);
        $stmt->execute();

        $row = $stmt->fetch();

        if ($row === false) {
            return null;
        }

        return new self((int) $row['id'], (string) $row['username'], (string) $row['password_hash']);
    }

    /**
     * Verify a plain-text password against the stored hash.
     */
    public function verifyPassword(string $password): bool
    {
        return password_verify($password, $this->passwordHash);
    }
}
