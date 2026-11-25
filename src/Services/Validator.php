<?php
declare(strict_types=1);
namespace App\Services;

/** Server-side validation. Each method returns [cleanData, errors]. */
final class Validator
{
    public const RACES    = ['100m', '200m', '400m', '800m', '1500m', 'Relay', 'Long Jump', 'High Jump', 'Shot Put'];
    public const STATUSES = ['Pending', 'Confirmed', 'Cancelled'];
    public const ROLES    = ['admin', 'organizer', 'student'];

    public static function school(array $in): array
    {
        $d = [
            'name'          => trim((string)($in['name'] ?? '')),
            'location'      => trim((string)($in['location'] ?? '')),
            'contact_email' => trim((string)($in['contact_email'] ?? '')),
        ];
        $e = [];
        if (mb_strlen($d['name']) < 3 || mb_strlen($d['name']) > 120)  $e['name'] = 'School name must be 3–120 characters.';
        if (mb_strlen($d['location']) < 2 || mb_strlen($d['location']) > 120) $e['location'] = 'Location is required (2–120 characters).';
        if (!filter_var($d['contact_email'], FILTER_VALIDATE_EMAIL) || mb_strlen($d['contact_email']) > 120)
            $e['contact_email'] = 'Enter a valid contact email.';
        return [$d, $e];
    }

    public static function event(array $in): array
    {
        $d = [
            'school_id'  => (int)($in['school_id'] ?? 0),
            'title'      => trim((string)($in['title'] ?? '')),
            'event_date' => trim((string)($in['event_date'] ?? '')),
            'venue'      => trim((string)($in['venue'] ?? '')),
        ];
        $e = [];
        if ($d['school_id'] <= 0) $e['school_id'] = 'Choose a school.';
        if (mb_strlen($d['title']) < 3 || mb_strlen($d['title']) > 150) $e['title'] = 'Title must be 3–150 characters.';
        $dt = \DateTime::createFromFormat('Y-m-d', $d['event_date']);
        if (!$dt || $dt->format('Y-m-d') !== $d['event_date']) $e['event_date'] = 'Enter a valid date (YYYY-MM-DD).';
        if (mb_strlen($d['venue']) < 3 || mb_strlen($d['venue']) > 150) $e['venue'] = 'Venue must be 3–150 characters.';
        return [$d, $e];
    }

    public static function registration(array $in): array
    {
        $d = [
            'event_id'      => (int)($in['event_id'] ?? 0),
            'student_name'  => trim((string)($in['student_name'] ?? '')),
            'class_name'    => trim((string)($in['class_name'] ?? '')),
            'race_category' => trim((string)($in['race_category'] ?? '')),
            'status'        => (string)($in['status'] ?? 'Pending'),
        ];
        $e = [];
        if ($d['event_id'] <= 0) $e['event_id'] = 'Choose an event.';
        if (mb_strlen($d['student_name']) < 3 || mb_strlen($d['student_name']) > 120) $e['student_name'] = 'Student name must be 3–120 characters.';
        if (mb_strlen($d['class_name']) < 1 || mb_strlen($d['class_name']) > 40) $e['class_name'] = 'Class is required (max 40 characters).';
        if (!in_array($d['race_category'], self::RACES, true)) $e['race_category'] = 'Choose a valid race category.';
        if (!in_array($d['status'], self::STATUSES, true)) $e['status'] = 'Choose a valid status.';
        return [$d, $e];
    }

    /** Admin-side user edit (password optional). */
    public static function user(array $in, bool $passwordRequired): array
    {
        $d = [
            'username' => trim((string)($in['username'] ?? '')),
            'email'    => trim((string)($in['email'] ?? '')),
            'role'     => (string)($in['role'] ?? 'student'),
            'password' => (string)($in['password'] ?? ''),
        ];
        $e = [];
        if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $d['username'])) $e['username'] = 'Username: 3–50 letters, digits, dot, dash or underscore.';
        if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($d['email']) > 120) $e['email'] = 'Enter a valid email address.';
        if (!in_array($d['role'], self::ROLES, true)) $e['role'] = 'Choose a valid role.';
        if (($passwordRequired || $d['password'] !== '') && !self::strongPassword($d['password']))
            $e['password'] = 'Password must be at least 8 characters with a letter and a digit.';
        return [$d, $e];
    }

    /** Public sign-up: role is limited to student/organizer. */
    public static function signup(array $in): array
    {
        [$d, $e] = self::user($in, true);
        if (!in_array($d['role'], ['student', 'organizer'], true)) $e['role'] = 'Choose Student or Organizer.';
        if (($in['password_confirm'] ?? '') !== $d['password']) $e['password_confirm'] = 'Passwords do not match.';
        return [$d, $e];
    }

    private static function strongPassword(string $p): bool
    {
        return mb_strlen($p) >= 8 && preg_match('/[A-Za-z]/', $p) && preg_match('/\d/', $p);
    }
}
