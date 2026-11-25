<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Services\AuthService;
use App\Support\{Auth, Csrf, Flash, Logger, View};

final class AuthController
{
    private function postOnly(string $back): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') View::redirect($back);
        Csrf::require();
    }

    public function loginForm(): void
    {
        if (Auth::check()) View::redirect('/');
        View::render('auth/login', ['title' => 'Log in', 'error' => Flash::get('error'), 'success' => Flash::get('success')]);
        Flash::clearOld();
    }

    public function login(): void
    {
        $this->postOnly('/login.php');
        $login = trim((string)($_POST['login'] ?? ''));
        $user = $login !== '' ? AuthService::attempt($login, (string)($_POST['password'] ?? '')) : null;
        if (!$user) {
            Logger::write('warning', 'Failed login', ['login' => $login, 'ip' => $_SERVER['REMOTE_ADDR'] ?? '']);
            Flash::set('error', 'Invalid username/email or password.');
            $_SESSION['_old'] = ['login' => $login];
            View::redirect('/login.php');
        }
        Auth::login($user);
        Flash::set('success', 'Welcome back, ' . $user['username'] . '.');
        View::redirect('/');
    }

    public function signupForm(): void
    {
        if (Auth::check()) View::redirect('/');
        View::render('auth/signup', ['title' => 'Create account', 'errors' => Flash::get('errors', [])]);
        Flash::clearOld();
    }

    public function signup(): void
    {
        $this->postOnly('/signup.php');
        [$user, $errors] = AuthService::register($_POST);
        if ($errors) {
            Flash::set('errors', array_values($errors));
            Flash::keepOld($_POST);
            View::redirect('/signup.php');
        }
        Auth::login($user);
        Flash::set('success', 'Account created. Welcome, ' . $user['username'] . '!');
        View::redirect('/');
    }

    public function logout(): void
    {
        $this->postOnly('/');
        Auth::logout();
        Flash::set('success', 'You have been logged out.');
        View::redirect('/login.php');
    }
}
