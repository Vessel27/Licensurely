<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\User;

final class AuthController extends Controller
{
    public function login(): void
    {
        if (Auth::check()) {
            redirect(Auth::landingPath());
        }

        $this->render('auth/login', ['title' => 'Sign in']);
    }

    public function authenticate(): void
    {
        $this->verifyCsrf();
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $user = filter_var($email, FILTER_VALIDATE_EMAIL) ? User::findByEmail($email) : null;

        if (!$user || !password_verify($password, $user['password_hash'])) {
            flash('danger', 'The email or password you entered is incorrect.');
            redirect('/login');
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
        redirect(Auth::landingPath());
    }

    public function register(): void
    {
        if (Auth::check()) {
            redirect(Auth::landingPath());
        }

        $this->render('auth/register', ['title' => 'Create account']);
    }

    public function createAccount(): void
    {
        $this->verifyCsrf();
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if (preg_match('/^.{2,120}$/us', $name) !== 1 || strlen($email) > 190
            || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || strlen($password) < 8 || strlen($password) > 200) {
            flash('danger', 'Enter a name and valid email, and choose a password with at least 8 characters.');
            redirect('/register');
        }

        try {
            $id = User::create($name, $email, $password);
        } catch (\PDOException $exception) {
            if ($exception->getCode() === '23000') {
                flash('danger', 'An account with that email already exists.');
                redirect('/register');
            }
            throw $exception;
        }

        session_regenerate_id(true);
        $_SESSION['user'] = User::find($id);
        redirect(Auth::landingPath());
    }

    public function logout(): void
    {
        $this->verifyCsrf();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        redirect('/');
    }
}
