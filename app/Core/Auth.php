<?php

namespace App\Core;

final class Auth
{
    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function requireUser(): void
    {
        if (!self::check()) {
            $_SESSION['flash'] = ['type' => 'info', 'message' => 'Sign in to continue.'];
            redirect('/login');
        }
    }

    public static function requireAdmin(): void
    {
        self::requireUser();
        if ((self::user()['role'] ?? '') !== 'admin') {
            http_response_code(403);
            echo '403 — Administrator access required.';
            exit;
        }
    }
}
