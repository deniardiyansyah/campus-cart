<?php

class Organization
{
    public static function schools(): array
    {
        return Database::fetchAll(
            "SELECT id, name FROM organizations WHERE type = 'school' AND is_active = 1 ORDER BY name"
        );
    }

    public static function schoolExists(int $id): bool
    {
        return $id > 0 && Database::value(
            "SELECT 1 FROM organizations WHERE id = ? AND type = 'school' AND is_active = 1",
            [$id]
        ) !== null;
    }
}
