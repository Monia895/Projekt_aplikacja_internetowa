<?php

declare(strict_types=1);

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

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

use App\Controller\DefaultController;
use App\Controller\ProductController;
use App\Controller\SecurityController;
use App\Controller\RoutineController;
use App\Controller\AnalyzerController;
use App\Routing;

require_once dirname(__DIR__) . '/vendor/autoload.php';

$routing = new Routing();

// TRASY DLA SKIN HARMONY
$routing->get('/quiz', DefaultController::class, 'quiz');
$routing->post('/quiz', DefaultController::class, 'quiz');
$routing->get('/', DefaultController::class, 'index');
$routing->get('/quiz', DefaultController::class, 'quiz');
$routing->get('/routine', RoutineController::class, 'index');
$routing->post('/routine/add', RoutineController::class, 'add');
$routing->post('/routine/delete', RoutineController::class, 'delete');
$routing->get('/analyzer', AnalyzerController::class, 'index');
$routing->post('/analyzer', AnalyzerController::class, 'index');
$routing->post('/analyzer/save', AnalyzerController::class, 'save');

$routing->get('/products', ProductController::class, 'index');
$routing->get('/products/create', ProductController::class, 'create');
$routing->post('/products/create', ProductController::class, 'create');
$routing->get('/products/{id}', ProductController::class, 'show');
$routing->post('/products/status', ProductController::class, 'updateStatus');
$routing->post('/products/delete', ProductController::class, 'delete');

$routing->get('/register', SecurityController::class, 'register');
$routing->post('/register', SecurityController::class, 'register');
$routing->get('/login', SecurityController::class, 'login');
$routing->post('/login', SecurityController::class, 'login');
$routing->post('/logout', SecurityController::class, 'logout');

// OCHRONA TRAS PRZED NIEZALOGOWANYMI UŻYTKOWNIKAMI
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$publicRoutes = ['/login', '/register'];

if (!in_array($currentPath, $publicRoutes, true) && empty($_SESSION['user_id'])) {
    header('Location: /login');
    exit;
}

if (in_array($currentPath, $publicRoutes, true) && !empty($_SESSION['user_id'])) {
    header('Location: /');
    exit;
}

$routeFound = $routing->dispatch(
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['REQUEST_URI'],
);

if (!$routeFound) {
    http_response_code(404);
    (new DefaultController())->notFound();
}