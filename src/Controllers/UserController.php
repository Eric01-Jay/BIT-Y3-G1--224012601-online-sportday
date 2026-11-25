<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\User;
use App\Services\Validator;
use App\Support\{Auth, Csrf, Flash, View};

/** Admin-only user management (CRUD for the users entity). */
final class UserController
{
    public function index(): void
    {
        Auth::require('admin');
        $q = trim((string)($_GET['q'] ?? ''));
        View::render('users/index', [
            'title' => 'Users', 'users' => User::all($q), 'q' => $q,
            'success' => Flash::get('success'), 'error' => Flash::get('error'),
        ]);
    }

    public function form(): void
    {
        Auth::require('admin');
        $id = (int)($_GET['id'] ?? 0);
        $u = $id ? User::find($id) : null;
        if ($id && !$u) { http_response_code(404); exit('User not found.'); }
        View::render('users/form', [
            'title' => $u ? 'Edit user' : 'New user', 'user' => $u, 'errors' => Flash::get('errors', []),
        ]);
        Flash::clearOld();
    }

    public function save(): void
    {
        Auth::require('admin');
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') View::redirect('/users.php');
        Csrf::require();
        $id = (int)($_POST['id'] ?? 0);
        [$d, $errors] = Validator::user($_POST, $id === 0);
        if (!$errors) {
            foreach (User::exists($d['username'], $d['email'], $id) as $row) {
                if (strcasecmp($row['username'], $d['username']) === 0) $errors['username'] = 'That username is already taken.';
                if (strcasecmp($row['email'], $d['email']) === 0)       $errors['email'] = 'That email is already registered.';
            }
        }
        if (!$errors && $id) {
            $current = User::find($id);
            if (!$current) { http_response_code(404); exit('User not found.'); }
            if ($current['role'] === 'admin' && $d['role'] !== 'admin' && User::countAdmins() <= 1)
                $errors['role'] = 'You cannot demote the last remaining admin.';
        }
        if ($errors) {
            Flash::set('errors', array_values($errors));
            Flash::keepOld($_POST);
            View::redirect($id ? "/user-form.php?id={$id}" : '/user-form.php');
        }
        $hash = $d['password'] !== '' ? password_hash($d['password'], PASSWORD_DEFAULT) : null;
        if ($id) { User::update($id, $d['username'], $d['email'], $d['role'], $hash); Flash::set('success', 'User updated.'); }
        else     { User::create($d['username'], $d['email'], (string)$hash, $d['role']);  Flash::set('success', 'User created.'); }
        View::redirect('/users.php');
    }

    public function delete(): void
    {
        Auth::require('admin');
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') View::redirect('/users.php');
        Csrf::require();
        $id = (int)($_POST['id'] ?? 0);
        $u = $id ? User::find($id) : null;
        if (!$u) { Flash::set('error', 'User not found.'); }
        elseif ($id === Auth::id()) { Flash::set('error', 'You cannot delete your own account while logged in.'); }
        elseif ($u['role'] === 'admin' && User::countAdmins() <= 1) { Flash::set('error', 'You cannot delete the last admin.'); }
        else { User::delete($id); Flash::set('success', 'User deleted.'); }
        View::redirect('/users.php');
    }
}
