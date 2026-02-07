<?php
require_once __DIR__ . '/../vendor/autoload.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Remove /api prefix
$uri = preg_replace('#^/api#', '', $uri);
$uri = rtrim($uri, '/') ?: '/';

// Parse route segments
$segments = explode('/', trim($uri, '/'));

$db = App\Models\Database::getInstance();

// Simple router
try {
    match(true) {
        // Auth
        $uri === '/auth/register' && $method === 'POST'
            => (new App\Controllers\AuthController($db))->register(),
        $uri === '/auth/login' && $method === 'POST'
            => (new App\Controllers\AuthController($db))->login(),
        $uri === '/auth/me' && $method === 'GET'
            => (new App\Controllers\AuthController($db))->me(),

        // Categories
        $uri === '/categories' && $method === 'GET'
            => (new App\Controllers\CategoryController($db))->index(),
        $uri === '/categories' && $method === 'POST'
            => (new App\Controllers\CategoryController($db))->store(),
        str_starts_with($uri, '/categories/') && $method === 'PUT'
            => (new App\Controllers\CategoryController($db))->update((int)$segments[1]),
        str_starts_with($uri, '/categories/') && $method === 'DELETE'
            => (new App\Controllers\CategoryController($db))->delete((int)$segments[1]),

        // Products
        $uri === '/products' && $method === 'GET'
            => (new App\Controllers\ProductController($db))->index(),
        $uri === '/products' && $method === 'POST'
            => (new App\Controllers\ProductController($db))->store(),
        str_starts_with($uri, '/products/') && $method === 'GET'
            => (new App\Controllers\ProductController($db))->show((int)$segments[1]),
        str_starts_with($uri, '/products/') && $method === 'PUT'
            => (new App\Controllers\ProductController($db))->update((int)$segments[1]),
        str_starts_with($uri, '/products/') && $method === 'DELETE'
            => (new App\Controllers\ProductController($db))->delete((int)$segments[1]),

        // Cart
        $uri === '/cart' && $method === 'GET'
            => (new App\Controllers\CartController($db))->index(),
        $uri === '/cart' && $method === 'POST'
            => (new App\Controllers\CartController($db))->add(),
        $uri === '/cart/sync' && $method === 'POST'
            => (new App\Controllers\CartController($db))->sync(),
        str_starts_with($uri, '/cart/') && $method === 'PUT'
            => (new App\Controllers\CartController($db))->update((int)$segments[1]),
        str_starts_with($uri, '/cart/') && $method === 'DELETE'
            => (new App\Controllers\CartController($db))->remove((int)$segments[1]),

        // Orders
        $uri === '/orders' && $method === 'GET'
            => (new App\Controllers\OrderController($db))->index(),
        $uri === '/orders' && $method === 'POST'
            => (new App\Controllers\OrderController($db))->store(),
        str_starts_with($uri, '/orders/') && count($segments) === 2 && $method === 'GET'
            => (new App\Controllers\OrderController($db))->show((int)$segments[1]),
        str_starts_with($uri, '/orders/') && str_ends_with($uri, '/status') && $method === 'PUT'
            => (new App\Controllers\OrderController($db))->updateStatus((int)$segments[1]),

        // Promo codes
        $uri === '/promo-codes' && $method === 'GET'
            => (new App\Controllers\PromoController($db))->index(),
        $uri === '/promo-codes' && $method === 'POST'
            => (new App\Controllers\PromoController($db))->store(),
        $uri === '/promo-codes/validate' && $method === 'POST'
            => (new App\Controllers\PromoController($db))->validate(),
        str_starts_with($uri, '/promo-codes/') && $method === 'DELETE'
            => (new App\Controllers\PromoController($db))->delete((int)$segments[1]),

        // Admin
        $uri === '/admin/stats' && $method === 'GET'
            => (new App\Controllers\AdminController($db))->stats(),
        $uri === '/admin/users' && $method === 'GET'
            => (new App\Controllers\AdminController($db))->users(),
        str_starts_with($uri, '/admin/users/') && $method === 'PUT'
            => (new App\Controllers\AdminController($db))->updateUser((int)$segments[2]),

        default => throw new Exception('Route not found', 404)
    };
} catch (Exception $e) {
    $code = $e->getCode() ?: 500;
    if ($code < 100 || $code > 599) $code = 500;
    http_response_code($code);
    echo json_encode(['error' => $e->getMessage()]);
}
