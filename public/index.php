<?php

require_once __DIR__ . '/../vendor/autoload.php';

use ilhamrhmtkbr\App\Controller\User\ForgotPasswordController;
use ilhamrhmtkbr\App\Controller\User\LoginController;
use ilhamrhmtkbr\App\Controller\User\RegisterController;
use ilhamrhmtkbr\App\Tool\Router;

Router::add('GET', '/login', LoginController::class, 'index');
Router::add('POST', '/login', LoginController::class, 'login');
Router::add('GET', '/register', RegisterController::class, 'index');
Router::add('GET', '/forgot-password', ForgotPasswordController::class, 'index');

Router::run();
