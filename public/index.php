<?php

require_once __DIR__ . '/../vendor/autoload.php';

use ilhamrhmtkbr\App\Controller\DashboardController;
use ilhamrhmtkbr\App\Controller\User\ForgotPasswordController;
use ilhamrhmtkbr\App\Controller\User\LoginController;
use ilhamrhmtkbr\App\Controller\User\ProfileController;
use ilhamrhmtkbr\App\Controller\User\RegisterController;
use ilhamrhmtkbr\App\Middleware\AuthMiddleware;
use ilhamrhmtkbr\App\Tool\Router;

Router::add('GET', '/login', LoginController::class, 'show', [AuthMiddleware::class]);
Router::add('POST', '/login', LoginController::class, 'login', [AuthMiddleware::class]);
Router::add('GET', '/logout', LoginController::class, 'logout', [AuthMiddleware::class]);
Router::add('GET', '/register', RegisterController::class, 'show', [AuthMiddleware::class]);
Router::add('POST', '/register', RegisterController::class, 'register', [AuthMiddleware::class]);
Router::add('GET', '/forgot-password', ForgotPasswordController::class, 'index', [AuthMiddleware::class]);

Router::add('GET', '/dashboard', DashboardController::class, 'dashboard', [AuthMiddleware::class]);
Router::add('GET', '/profile', ProfileController::class, 'show', [AuthMiddleware::class]);
Router::add('POST', '/profile', ProfileController::class, 'update', [AuthMiddleware::class]);

Router::run();
