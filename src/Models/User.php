<?php
declare(strict_types=1);
namespace App\Models;

use App\Config\Database;

final class User
{
    public static function findByLogin(string $login): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM users WHERE username = :u1 OR email = :u2 LIMIT 1');
        $stmt->execute(['u1' => $login, 'u2' => $login]);
        return $stmt->fetch() ?: null;
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT user_id, username, email, role, created_at FROM users WHERE user_id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function exists(string $username, string $email, int $exceptId = 0): array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT username, email FROM users WHERE (username = :u OR email = :e) AND user_id <> :id');
        $stmt->execute(['u' => $username, 'e' => $email, 'id' => $exceptId]);
        return $stmt->fetchAll();
    }

    public static function all(string $search = ''): array
    {
        $sql = 'SELECT user_id, username, email, role, created_at FROM users WHERE 1=1';
        $p = [];
        if ($search !== '') {
            $sql .= ' AND (username LIKE :s1 OR email LIKE :s2)';
            $p = ['s1' => "%{$search}%", 's2' => "%{$search}%"];
        }
        $stmt = Database::pdo()->prepare($sql . ' ORDER BY created_at DESC, user_id DESC');
        $stmt->execute($p);
        return $stmt->fetchAll();
    }

    public static function create(string $username, string $email, string $hash, string $role): int
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO users (username, email, password_hash, role) VALUES (:u, :e, :h, :r)');
        $stmt->execute(['u' => $username, 'e' => $email, 'h' => $hash, 'r' => $role]);
        return (int)Database::pdo()->lastInsertId();
    }

    public static function update(int $id, string $username, string $email, string $role, ?string $hash = null): void
    {
        $sql = 'UPDATE users SET username = :u, email = :e, role = :r' . ($hash ? ', password_hash = :h' : '') . ' WHERE user_id = :id';
        $p = ['u' => $username, 'e' => $email, 'r' => $role, 'id' => $id];
        if ($hash) $p['h'] = $hash;
        Database::pdo()->prepare($sql)->execute($p);
    }

    public static function delete(int $id): void
    {
        Database::pdo()->prepare('DELETE FROM users WHERE user_id = :id')->execute(['id' => $id]);
    }

    public static function countAdmins(): int
    {
        return (int)Database::pdo()->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
    }
}
