<?php

// 使用 PHP 内置开发服务器时（php -S 0.0.0.0:8000 -t public public/index.php），
// 已存在的静态资源（css/js/图片）直接由内置服务器返回，其余请求走路由。
if (PHP_SAPI === 'cli-server') {
    $staticPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $staticFile = realpath(__DIR__ . $staticPath);
    if ($staticFile !== false && is_file($staticFile) && str_starts_with($staticFile, __DIR__ . DIRECTORY_SEPARATOR)) {
        return false;
    }
}

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../src/Core/Autoloader.php';

\App\Core\Autoloader::register(__DIR__ . '/../src/');

session_start();

use App\Core\Router;
use App\Controller\GoodsController;
use App\Controller\UserController;
use App\Controller\OrderController;

$router = new Router();

// 首页
$router->get('/', [GoodsController::class, 'home']);

// 分类与卖家主页
$router->get('/goods/category/{tag}', [GoodsController::class, 'category']);
$router->get('/seller/{id}', [GoodsController::class, 'seller']);

// 商品
$router->get('/goods/detail/{id}', [GoodsController::class, 'detail']);
$router->get('/goods/search', [GoodsController::class, 'search']);
$router->get('/goods/sell', [GoodsController::class, 'sellForm']);
$router->post('/goods/sell', [GoodsController::class, 'sellSubmit']);
$router->post('/goods/delist/{id}', [GoodsController::class, 'delist']);
$router->post('/goods/relist/{id}', [GoodsController::class, 'relist']);
$router->post('/goods/favorite/{id}', [GoodsController::class, 'favoriteToggle']);

// 收藏 & 历史
$router->get('/favorites', [GoodsController::class, 'favorites']);
$router->get('/history', [GoodsController::class, 'history']);
$router->get('/my-orders', [GoodsController::class, 'myOrders']);

// 用户
$router->get('/user/login', [UserController::class, 'loginForm']);
$router->post('/user/login', [UserController::class, 'loginSubmit']);
$router->get('/user/register', [UserController::class, 'registerForm']);
$router->post('/user/register', [UserController::class, 'registerSubmit']);
$router->get('/user/logout', [UserController::class, 'logout']);

// 订单
$router->get('/order/pay/{id}', [OrderController::class, 'payForm']);
$router->post('/order/pay/{id}', [OrderController::class, 'paySubmit']);
$router->get('/my-purchases', [OrderController::class, 'myPurchases']);
$router->get('/order/status/{id}', [OrderController::class, 'status']);
$router->get('/order/review/{id}', [OrderController::class, 'reviewForm']);
$router->post('/order/review/{id}', [OrderController::class, 'reviewSubmit']);

try {
    $router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
} catch (\RuntimeException $e) {
    // 数据库连接失败等运行时错误：显示友好错误页而不是白屏
    http_response_code(500);
    $__template = 'error';
    $message = $e->getMessage();
    $show_categories = false;
    require __DIR__ . '/../templates/layout.php';
} catch (\PDOException $e) {
    http_response_code(500);
    $__template = 'error';
    $message = '数据库操作出错：' . $e->getMessage();
    $show_categories = false;
    require __DIR__ . '/../templates/layout.php';
}
