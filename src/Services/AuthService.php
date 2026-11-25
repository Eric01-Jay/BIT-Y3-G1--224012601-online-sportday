<?php
declare(strict_types=1);
namespace App\Services;

use App\Models\User;

final class AuthService
{
    /** @return array [user|null, errors] */
    public static function register(array $in): array
    {
        [$d, $errors] = Validator::signup($in);
        if (!$errors) {
            foreach (User::exists($d['username'], $d['email']) as $row) {
                if (strcasecmp($row['username'], $d['username']) === 0) $errors['username'] = 'That username is already taken.';
                if (strcasecmp($row['email'], $d['email']) === 0)       $errors['email'] = 'That email is already registered.';
            }
        }
        if ($errors) return [null, $errors];
        $id = User::create($d['username'], $d['email'], password_hash($d['password'], PASSWORD_DEFAULT), $d['role']);
        return [User::find($id), []];
    }

    public static function attempt(string $login, string $password): ?array
    {
        $user = User::findByLogin(trim($login));
        // Always run a hash check so response time does not reveal whether the user exists.
        $hash = $user['password_hash'] ?? '$2y$10$usesomesillystringforsaltuyJq8qVQeGQc5Dq1kqkRrJ0Gm1uG';
        $ok = password_verify($password, $hash);
        return ($user && $ok) ? $user : null;
    }
}
