<?php

declare(strict_types=1);

use App\Controller\WelcomeController;
use App\Model\CategorieModel;
use App\Middleware\SecurityHeadersMiddleware;
use flight\net\Router;

/** @var \flight\Engine $app */
/** @var Router $router */
$database = new PDO('sqlite:' . dirname(__DIR__, 2) . '/data/shop.db');
$database->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$database->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

$controller = new WelcomeController($app, new CategorieModel($database));

$router->group('', function (Router $router) use ($controller): void {
    $router->get('/', [$controller, 'index']);
}, [SecurityHeadersMiddleware::class]);
