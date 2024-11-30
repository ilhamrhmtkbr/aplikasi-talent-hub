<?php

require_once __DIR__ . '/../vendor/autoload.php';

use ilhamrhmtkbr\App\Controller\CandidateController;
use ilhamrhmtkbr\App\Controller\UserController;
use ilhamrhmtkbr\App\Middleware\AuthMiddleware;
use ilhamrhmtkbr\App\Tool\Router;

Router::add('GET', '/user/login', UserController::class, 'viewLogin', [AuthMiddleware::class]);
Router::add('POST', '/user/login', UserController::class, 'postLogin', [AuthMiddleware::class]);

Router::add('POST', '/user/logout', UserController::class, 'doLogout', [AuthMiddleware::class]);

Router::add('GET', '/user/register', UserController::class, 'viewRegister', [AuthMiddleware::class]);
Router::add('POST', '/user/register', UserController::class, 'postRegister', [AuthMiddleware::class]);

Router::add('GET', '/user/profile', UserController::class, 'viewProfile', [AuthMiddleware::class]);
Router::add('POST', '/user/profile-update-image', UserController::class, 'updateImage', [AuthMiddleware::class]);
Router::add('POST', '/user/profile-update-email', UserController::class, 'updateEmail', [AuthMiddleware::class]);
Router::add('POST', '/user/profile-update-password', UserController::class, 'updatePassword', [AuthMiddleware::class]);
Router::add('POST', '/user/profile-update-phone', UserController::class, 'updatePhone', [AuthMiddleware::class]);

Router::add('GET', '/candidate/jobs', CandidateController::class, 'viewJobs', [AuthMiddleware::class]);

Router::run();
