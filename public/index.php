<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

use App\Controller\DefaultController;
use App\Controller\ProductController;
use App\Routing;
use App\Database;
use App\Repository\ProductRepository;
use App\Controller\SecurityController;


require_once dirname(__DIR__) . '/vendor/autoload.php';

$routing = new Routing();

// TRASY DLA SKIN HARMONY
$routing->get('/', DefaultController::class, 'index');
$routing->get('/quiz', DefaultController::class, 'quiz');
$routing->get('/products', ProductController::class, 'index');
$routing->post('/products', ProductController::class, 'index');
$routing->get('/products/{id}', ProductController::class, 'show');
$routing->get('/routine', DefaultController::class, 'routine');
$routing->get('/analyzer', DefaultController::class, 'analyzer');
$routing->get('/products', ProductController::class, 'index');
$routing->get('/products/create', ProductController::class, 'create');
$routing->post('/products/create', ProductController::class, 'create');
$routing->get('/register', SecurityController::class, 'register');
$routing->post('/register', SecurityController::class, 'register');
$routing->get('/login', SecurityController::class, 'login');
$routing->post('/login', SecurityController::class, 'login');
$routing->get('/logout', SecurityController::class, 'logout');

$routeFound = $routing->dispatch(
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['REQUEST_URI'],
);

if (!$routeFound) {
    http_response_code(404);
    (new DefaultController())->notFound();
}

