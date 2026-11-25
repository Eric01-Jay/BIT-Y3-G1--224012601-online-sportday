<?php
declare(strict_types=1);
namespace App\Models;

use App\Config\Database;

final class Event
{
    public static function all(string $search = '', int $schoolId = 0): array
    {
        $sql = 'SELECT e.*, s.name AS school_name,
                       (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.event_id) AS reg_count
                FROM events e JOIN schools s ON s.school_id = e.school_id WHERE 1=1';
        $p = [];
        if ($search !== '') {
            $sql .= ' AND (e.title LIKE :s1 OR e.venue LIKE :s2 OR s.name LIKE :s3)';
            $p += ['s1' => "%{$search}%", 's2' => "%{$search}%", 's3' => "%{$search}%"];
        }
        if ($schoolId > 0) {
            $sql .= ' AND e.school_id = :sid';
            $p['sid'] = $schoolId;
        }
        $stmt = Database::pdo()->prepare($sql . ' ORDER BY e.event_date ASC, e.event_id ASC');
        $stmt->execute($p);
        return $stmt->fetchAll();
    }

    public static function options(): array
    {
        return Database::pdo()->query(
            'SELECT e.event_id, e.title, e.event_date FROM events e ORDER BY e.event_date, e.title')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT e.*, s.name AS school_name FROM events e JOIN schools s ON s.school_id = e.school_id WHERE e.event_id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function upcoming(int $limit = 5): array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT e.event_id, e.title, e.event_date, e.venue, s.name AS school_name
             FROM events e JOIN schools s ON s.school_id = e.school_id
             WHERE e.event_date >= CURDATE() ORDER BY e.event_date ASC LIMIT :lim');
        $stmt->bindValue('lim', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function create(array $d): int
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO events (school_id, title, event_date, venue) VALUES (:school_id, :title, :event_date, :venue)');
        $stmt->execute($d);
        return (int)Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $d): void
    {
        $stmt = Database::pdo()->prepare(
            'UPDATE events SET school_id = :school_id, title = :title, event_date = :event_date, venue = :venue WHERE event_id = :id');
        $stmt->execute($d + ['id' => $id]);
    }

    public static function delete(int $id): void
    {
        Database::pdo()->prepare('DELETE FROM events WHERE event_id = :id')->execute(['id' => $id]);
    }
}
