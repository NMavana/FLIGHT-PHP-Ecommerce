<?php

declare(strict_types=1);

use App\Controller\WelcomeController;
use App\Controller\AdminController;
use App\Model\CategorieModel;
use App\Model\ProduitModel;
use App\Middleware\SecurityHeadersMiddleware;
use flight\net\Router;

/** @var \flight\Engine $app */
/** @var Router $router */
$database = new PDO('sqlite:' . dirname(__DIR__, 2) . '/data/shop.db');
$database->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$database->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$database->exec('PRAGMA foreign_keys = ON');

$categoryModel = new CategorieModel($database);
$productModel = new ProduitModel($database);
$controller = new WelcomeController($app, $categoryModel, $productModel);
$adminController = new AdminController($app, $categoryModel, $productModel);

$router->group('', function (Router $router) use ($controller, $adminController): void {
    $router->get('/', [$controller, 'index']);
    $router->get('/categorie/@id:[0-9]+', [$controller, 'category']);
    $router->get('/produit/@id:[0-9]+', [$controller, 'product']);

    $router->get('/admin', [$adminController, 'index']);
    $router->get('/admin/produits', [$adminController, 'productList']);
    $router->get('/admin/produits/ajout', [$adminController, 'productNew']);
    $router->post('/admin/produits/ajout', [$adminController, 'productCreate']);
    $router->get('/admin/produits/@id:[0-9]+/modifier', [$adminController, 'productEdit']);
    $router->post('/admin/produits/@id:[0-9]+/modifier', [$adminController, 'productUpdate']);
    $router->post('/admin/produits/@id:[0-9]+/supprimer', [$adminController, 'productDelete']);

    $router->get('/admin/categories', [$adminController, 'categoryList']);
    $router->get('/admin/categories/ajout', [$adminController, 'categoryNew']);
    $router->post('/admin/categories/ajout', [$adminController, 'categoryCreate']);
    $router->get('/admin/categories/@id:[0-9]+/modifier', [$adminController, 'categoryEdit']);
    $router->post('/admin/categories/@id:[0-9]+/modifier', [$adminController, 'categoryUpdate']);
    $router->post('/admin/categories/@id:[0-9]+/supprimer', [$adminController, 'categoryDelete']);
}, [SecurityHeadersMiddleware::class]);
