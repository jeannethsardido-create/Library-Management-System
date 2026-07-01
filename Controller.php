<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function view(string $template, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $view = __DIR__ . '/../Views/' . $template . '.php';
        require __DIR__ . '/../Views/layout.php';
    }

    protected function validateCsrf(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !Csrf::validate($_POST['_csrf'] ?? '')) {
            http_response_code(419);
            exit('Invalid CSRF token.');
        }
    }
}
