<?php

namespace App\Core;

class Controller
{
    protected function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = APP_ROOT . '/app/Views/' . $view . '.php';

        if (!is_file($viewFile)) {
            throw new \RuntimeException('View not found: ' . $view);
        }

        $layoutFile = str_starts_with($view, 'admin/')
            ? APP_ROOT . '/app/Views/admin/layout.php'
            : APP_ROOT . '/app/Views/layout.php';
        require $layoutFile;
    }

    protected function verifyCsrf(): void
    {
        $token = $_POST['_token'] ?? '';
        if (!is_string($token) || empty($_SESSION['_token']) || !hash_equals($_SESSION['_token'], $token)) {
            http_response_code(419);
            exit('Your session expired. Please go back, refresh, and try again.');
        }
    }
}
