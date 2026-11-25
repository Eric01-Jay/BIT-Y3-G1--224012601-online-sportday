<?php
declare(strict_types=1);
namespace App\Models;

use App\Config\Database;

final class Registration
{
    public static function all(string $search = '', string $status = '', int $eventId = 0): array
    {
        $sql = 'SELECT r.*, e.title AS event_title, e.event_date, s.name AS school_name
                FROM registrations r
                JOIN events e  ON e.event_id  = r.event_id
                JOIN schools s ON s.school_id = e.school_id
                WHERE 1=1';
        $p = [];
        if ($search !== '') {
            $sql .= ' AND (r.student_name LIKE :s1 OR r.class_name LIKE :s2 OR r.race_category LIKE :s3 OR e.title LIKE :s4)';
            $p += ['s1' => "%{$search}%", 's2' => "%{$search}%", 's3' => "%{$search}%", 's4' => "%{$search}%"];
        }
        if ($status !== '') { $sql .= ' AND r.status = :status'; $p['status'] = $status; }
        if ($eventId > 0)   { $sql .= ' AND r.event_id = :eid';  $p['eid'] = $eventId; }
        $stmt = Database::pdo()->prepare($sql . ' ORDER BY e.event_date ASC, r.reg_id DESC');
        $stmt->execute($p);
        return $stmt->fetchAll();
    }

    public static function forEvent(int $eventId): array
    {
        return self::all('', '', $eventId);
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM registrations WHERE reg_id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function duplicate(int $eventId, string $name, string $race, int $exceptId = 0): bool
    {
        $stmt = Database::pdo()->prepare(
            'SELECT COUNT(*) FROM registrations
             WHERE event_id = :e AND student_name = :n AND race_category = :r AND reg_id <> :id');
        $stmt->execute(['e' => $eventId, 'n' => $name, 'r' => $race, 'id' => $exceptId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public static function create(array $d): int
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO registrations (event_id, student_name, class_name, race_category, status)
             VALUES (:event_id, :student_name, :class_name, :race_category, :status)');
        $stmt->execute($d);
        return (int)Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $d): void
    {
        $stmt = Database::pdo()->prepare(
            'UPDATE registrations SET event_id = :event_id, student_name = :student_name,
                    class_name = :class_name, race_category = :race_category, status = :status
             WHERE reg_id = :id');
        $stmt->execute($d + ['id' => $id]);
    }

    public static function delete(int $id): void
    {
        Database::pdo()->prepare('DELETE FROM registrations WHERE reg_id = :id')->execute(['id' => $id]);
    }

    public static function stats(): array
    {
        $pdo = Database::pdo();
        $reg = $pdo->query("SELECT COUNT(*) AS registrations,
                                   COALESCE(SUM(status = 'Confirmed'), 0) AS confirmed,
                                   COALESCE(SUM(status = 'Pending'), 0)   AS pending,
                                   COALESCE(SUM(status = 'Cancelled'), 0) AS cancelled
                            FROM registrations")->fetch();
        $reg['schools'] = (int)$pdo->query('SELECT COUNT(*) FROM schools')->fetchColumn();
        $reg['events']  = (int)$pdo->query('SELECT COUNT(*) FROM events')->fetchColumn();
        return array_map('intval', $reg);
    }
}
