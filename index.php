<?php
require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/core/router/Router.php';
require_once __DIR__ . '/core/autoload.php'; // <-- New line

use Bramus\Router\Router;
use App\Controllers\HomeController;
use App\Controllers\AboutController;

$router = new Router();

// Routes
$router->get('/', [new HomeController(), 'index']);
$router->get('/about', [new AboutController(), 'index']);

$router->set404(function() {
    http_response_code(404);
    echo '<h1>404 Not Found</h1>';
});

$router->run();


