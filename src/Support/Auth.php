<?php
declare(strict_types=1);
namespace App\Support;

final class Auth
{
    public static function user(): ?array { return $_SESSION['user'] ?? null; }
    public static function check(): bool  { return isset($_SESSION['user']); }
    public static function id(): int      { return (int)($_SESSION['user']['user_id'] ?? 0); }
    public static function role(): string { return (string)($_SESSION['user']['role'] ?? 'guest'); }

    public static function login(array $user): void
    {
        session_regenerate_id(true);               // prevent session fixation
        $_SESSION['user'] = [
            'user_id'  => (int)$user['user_id'],
            'username' => $user['username'],
            'role'     => $user['role'],
        ];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
    }

    public static function hasRole(string ...$roles): bool
    {
        return in_array(self::role(), $roles, true);
    }

    /** Page guard: redirect guests to login, forbid wrong roles. */
    public static function require(string ...$roles): void
    {
        if (!self::check()) {
            Flash::set('error', 'Please log in to continue.');
            View::redirect('/login.php');
        }
        if ($roles && !self::hasRole(...$roles)) {
            http_response_code(403);
            View::render('errors/403', ['title' => 'Forbidden']);
            exit;
        }
    }

    /** API guard: JSON 401/403 instead of redirects. */
    public static function requireApi(string ...$roles): void
    {
        if (!self::check()) Response::json(['ok' => false, 'error' => 'Login required'], 401);
        if ($roles && !self::hasRole(...$roles)) Response::json(['ok' => false, 'error' => 'Forbidden'], 403);
    }
}
