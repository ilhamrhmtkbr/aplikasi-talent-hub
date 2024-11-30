<?php

require_once __DIR__ . '/../vendor/autoload.php';

use ilhamrhmtkbr\App\Controller\User\UserController;
use ilhamrhmtkbr\App\Middleware\AuthMiddleware;
use ilhamrhmtkbr\App\Tool\Router;

Router::add('GET', '/login', UserController::class, 'viewLogin', [AuthMiddleware::class]);
Router::add('POST', '/login', UserController::class, 'postLogin', [AuthMiddleware::class]);

Router::add('POST', '/logout', UserController::class, 'doLogout', [AuthMiddleware::class]);

Router::add('GET', '/register', UserController::class, 'viewRegister', [AuthMiddleware::class]);
Router::add('POST', '/register', UserController::class, 'postRegister', [AuthMiddleware::class]);

Router::add('GET', '/profile', UserController::class, 'viewProfile', [AuthMiddleware::class]);
Router::add('POST', '/profile-update-image', UserController::class, 'updateImage', [AuthMiddleware::class]);
Router::add('POST', '/profile-update-email', UserController::class, 'updateEmail', [AuthMiddleware::class]);
Router::add('POST', '/profile-update-password', UserController::class, 'updatePassword', [AuthMiddleware::class]);
Router::add('POST', '/profile-update-phone', UserController::class, 'updatePhone', [AuthMiddleware::class]);

Router::run();
