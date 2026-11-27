<?php

declare(strict_types=1);

use App\Controller\DefaultController;
use App\Controller\PantryController;
use App\Controller\SecurityController;
use App\Routing;

require_once dirname(__DIR__) . '/vendor/autoload.php';

$isHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$routing = new Routing();

$routing->get('/', DefaultController::class, 'index');
$routing->get('/pantry', PantryController::class, 'index');
$routing->get('/pantry/add', PantryController::class, 'create');
$routing->post('/pantry/add', PantryController::class, 'create');
$routing->get('/pantry/{id}', PantryController::class, 'show');
$routing->post('/pantry/{id}/consume', PantryController::class, 'consume');
$routing->post('/pantry/{id}/discard', PantryController::class, 'discard');
$routing->post('/pantry/{id}/delete', PantryController::class, 'delete');
$routing->get('/history', PantryController::class, 'history');
$routing->get('/login', SecurityController::class, 'login');
$routing->post('/login', SecurityController::class, 'login');
$routing->get('/register', SecurityController::class, 'register');
$routing->post('/register', SecurityController::class, 'register');
$routing->post('/logout', SecurityController::class, 'logout');

$routeFound = $routing->dispatch(
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['REQUEST_URI'],
);

if (!$routeFound) {
    http_response_code(404);
    (new DefaultController())->notFound();
}
