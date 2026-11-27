<?php

declare(strict_types=1);

namespace App\Controller;

use App\Database;
use App\Repository\UserRepository;
use PDOException;

final class SecurityController extends AppController
{
    private UserRepository $users;

    public function __construct(?UserRepository $userRepository = null)
    {
        $this->users = $userRepository ?? new UserRepository((new Database())->connect());
    }

    public function register(): void
    {
        if (!$this->isPost()) {
            $this->render('register', [
                'pageTitle' => 'FoodSaver - Register',
                'csrfToken' => $this->csrfToken(),
            ]);
            return;
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $confirmation = (string) ($_POST['passwordConfirmation'] ?? '');
        $token = (string) ($_POST['csrfToken'] ?? '');

        $errors = [];

        if (!$this->isCsrfTokenValid($token)) {
            http_response_code(403);
            $errors[] = 'Form expired. Please refresh the page and try again.';
        }
        if ($name === '') {
            $errors[] = 'Please enter your name.';
        }
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors[] = 'Please enter a valid email address.';
        }
        if (mb_strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters long.';
        }
        if ($password !== $confirmation) {
            $errors[] = 'Passwords do not match.';
        }
        if ($errors === [] && $this->users->findByEmail($email) !== null) {
            $errors[] = 'An account with this email address already exists.';
        }

        if ($errors !== []) {
            if (http_response_code() !== 403) {
                http_response_code(422);
            }
            $this->render('register', [
                'pageTitle' => 'FoodSaver - Register',
                'csrfToken' => $this->csrfToken(),
                'errors' => $errors,
                'form' => ['name' => $name, 'email' => $email],
            ]);
            return;
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $this->users->create($name, $email, $passwordHash);
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23505') {
                http_response_code(422);
                $this->render('register', [
                    'pageTitle' => 'FoodSaver - Register',
                    'csrfToken' => $this->csrfToken(),
                    'errors' => ['An account with this email address already exists.'],
                    'form' => ['name' => $name, 'email' => $email],
                ]);
                return;
            }
            throw $exception;
        }

        $this->redirect('/login?registered=1');
    }

    public function login(): void
    {
        if (!$this->isPost()) {
            $this->render('login', [
                'pageTitle' => 'FoodSaver - Log in',
                'csrfToken' => $this->csrfToken(),
                'registered' => isset($_GET['registered']) && $_GET['registered'] === '1',
            ]);
            return;
        }

        $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $token = (string) ($_POST['csrfToken'] ?? '');

        if (!$this->isCsrfTokenValid($token)) {
            http_response_code(403);
            $this->render('login', [
                'pageTitle' => 'FoodSaver - Log in',
                'csrfToken' => $this->csrfToken(),
                'errors' => ['Form expired. Please refresh the page and try again.'],
                'email' => $email,
            ]);
            return;
        }

        $user = $this->users->findByEmail($email);

        if ($user === null || !password_verify($password, (string) $user['password_hash'])) {
            http_response_code(422);
            $this->render('login', [
                'pageTitle' => 'FoodSaver - Log in',
                'csrfToken' => $this->csrfToken(),
                'errors' => ['Invalid email or password.'],
                'email' => $email,
            ]);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_email'] = (string) $user['email'];
        $_SESSION['user_name'] = (string) $user['name'];
        $_SESSION['user_role'] = (string) ($user['role'] ?? 'user');
        $_SESSION['logged_in_at'] = time();

        $this->redirect('/pantry');
    }

    public function logout(): void
    {
        $token = (string) ($_POST['csrfToken'] ?? '');

        if (!$this->isCsrfTokenValid($token)) {
            http_response_code(403);
            exit('Invalid CSRF token');
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }

        session_destroy();
        $this->redirect('/login');
    }
}
