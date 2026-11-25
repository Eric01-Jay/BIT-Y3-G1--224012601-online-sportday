<?php
declare(strict_types=1);
namespace App\Models;

use App\Config\Database;

final class School
{
    public static function all(string $search = ''): array
    {
        $sql = 'SELECT s.*, (SELECT COUNT(*) FROM events e WHERE e.school_id = s.school_id) AS event_count
                FROM schools s WHERE 1=1';
        $p = [];
        if ($search !== '') {
            $sql .= ' AND (s.name LIKE :s1 OR s.location LIKE :s2)';
            $p = ['s1' => "%{$search}%", 's2' => "%{$search}%"];
        }
        $stmt = Database::pdo()->prepare($sql . ' ORDER BY s.name');
        $stmt->execute($p);
        return $stmt->fetchAll();
    }

    public static function options(): array
    {
        return Database::pdo()->query('SELECT school_id, name FROM schools ORDER BY name')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM schools WHERE school_id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function nameTaken(string $name, int $exceptId = 0): bool
    {
        $stmt = Database::pdo()->prepare('SELECT COUNT(*) FROM schools WHERE name = :n AND school_id <> :id');
        $stmt->execute(['n' => $name, 'id' => $exceptId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public static function create(array $d): int
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO schools (name, location, contact_email) VALUES (:name, :location, :contact_email)');
        $stmt->execute($d);
        return (int)Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $d): void
    {
        $stmt = Database::pdo()->prepare(
            'UPDATE schools SET name = :name, location = :location, contact_email = :contact_email WHERE school_id = :id');
        $stmt->execute($d + ['id' => $id]);
    }

    public static function delete(int $id): void
    {
        Database::pdo()->prepare('DELETE FROM schools WHERE school_id = :id')->execute(['id' => $id]);
    }
}
