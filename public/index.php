<?php
// ============================================================
//  C11 — Point d'entrée unique : public/index.php
//  Toutes les requêtes HTTP passent ici (via .htaccess)
//  C'est le "Front Controller" du pattern MVC.
// ============================================================

declare(strict_types=1);

// --- Autoload manuel (remplace Composer pour la démonstration) ---
$srcPath = __DIR__ . '/../src/';
require $srcPath . 'Database.php';
require $srcPath . 'Session.php';
require $srcPath . 'Model/Category.php';
require $srcPath . 'Model/Product.php';
require $srcPath . 'Model/Cart.php';
require $srcPath . 'Repository/ProductRepository.php';
require $srcPath . 'Controller/ProductController.php';
require $srcPath . 'Router.php';

// --- Déclaration des routes ---
$router = new Router();

// Routes GET
$router->get('/products',       ProductController::class, 'index');
$router->get('/products/{id}',  ProductController::class, 'show');
$router->get('/cart', ProductController::class, 'cart');

// Routes POST
$router->post('/cart/add',      ProductController::class, 'addToCart');

// --- Dispatch ---
$uri    = $_SERVER['REQUEST_URI']  ?? '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$router->dispatch($uri, $method);
