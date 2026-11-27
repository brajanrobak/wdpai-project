<?php

declare(strict_types=1);

namespace App\Controller;

abstract class AppController
{
    protected function isGet(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET';
    }

    protected function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . $path, true, 303);
        exit;
    }

    protected function requireLogin(): void
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
    }

    protected function requireRole(string $role): void
    {
        $this->requireLogin();

        if (($_SESSION['user_role'] ?? '') !== $role) {
            http_response_code(403);
            exit('Forbidden');
        }
    }

    protected function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    protected function isCsrfTokenValid(string $token): bool
    {
        return isset($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }

    protected function render(string $template, array $variables = []): void
    {
        $templatePath = dirname(__DIR__, 2) . '/public/views/' . $template . '.html.php';

        if (!is_file($templatePath)) {
            throw new \RuntimeException('View not found: ' . $template);
        }

        $defaults = [
            'csrfToken' => $this->csrfToken(),
            'isLoggedIn' => !empty($_SESSION['user_id']),
            'currentUserName' => (string) ($_SESSION['user_name'] ?? ''),
            'currentUserRole' => (string) ($_SESSION['user_role'] ?? ''),
        ];

        extract(array_merge($defaults, $variables), EXTR_SKIP);
        require $templatePath;
    }
}
