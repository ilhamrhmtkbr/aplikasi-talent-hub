<?php

require_once __DIR__ . '/../vendor/autoload.php';

use ilhamrhmtkbr\App\Controller\DashboardController;
use ilhamrhmtkbr\App\Controller\User\ForgotPasswordController;
use ilhamrhmtkbr\App\Controller\User\LoginController;
use ilhamrhmtkbr\App\Controller\User\RegisterController;
use ilhamrhmtkbr\App\Tool\Router;

Router::add('GET', '/login', LoginController::class, 'show');
Router::add('POST', '/login', LoginController::class, 'login');
Router::add('GET', '/logout', LoginController::class, 'logout');
Router::add('GET', '/register', RegisterController::class, 'show');
Router::add('POST', '/register', RegisterController::class, 'register');
Router::add('GET', '/forgot-password', ForgotPasswordController::class, 'index');

Router::add('GET', '/dashboard', DashboardController::class, 'dashboard');

Router::run();
