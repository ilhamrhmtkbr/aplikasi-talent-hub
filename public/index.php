<?php

require_once __DIR__ . '/../vendor/autoload.php';

use ilhamrhmtkbr\App\Controller\User\LoginController;
use ilhamrhmtkbr\App\Tool\Router;

Router::add('GET', '/login', LoginController::class, 'index');

Router::run();
