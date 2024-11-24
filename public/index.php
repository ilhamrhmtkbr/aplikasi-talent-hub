<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Nama\NameSpace\Nya\Apa\App\Router;
use Nama\NameSpace\Nya\Apa\Controller\HomeController;
use Nama\NameSpace\Nya\Apa\Controller\ProductController;
use Nama\NameSpace\Nya\Apa\Middleware\AuthMiddleware;

Router::add('GET', '/products/([0-9a-zA-Z]*)/categories/([0-9a-zA-Z]*)', ProductController::class, 'categories'); 

Router::add('GET', '/', HomeController::class, 'index');
Router::add('GET', '/hello', HomeController::class, 'hello',[AuthMiddleware::class]);
// Authmiddleware artinya apa? jadi kalo mau mengakses hello kita harus login dahulu
Router::add('GET', '/world', HomeController::class, 'world',[AuthMiddleware::class]);

Router::run();