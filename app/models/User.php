<?php

class User
{
    public static function findById(int $id): ?array
    {
        return Database::fetch('SELECT * FROM users WHERE id = ? LIMIT 1', [$id]);
    }

    public static function findByEmail(string $email): ?array
    {
        return Database::fetch('SELECT * FROM users WHERE email = ? LIMIT 1', [$email]);
    }

    public static function emailExists(string $email): bool
    {
        return Database::value('SELECT 1 FROM users WHERE email = ? LIMIT 1', [$email]) !== null;
    }

    public static function create(array $data): int
    {
        return Database::insert('users', $data);
    }
}
