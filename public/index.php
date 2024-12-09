<?php

require_once __DIR__ . '/../vendor/autoload.php';

use ilhamrhmtkbr\App\Controller\CandidateController;
use ilhamrhmtkbr\App\Controller\HomeController;
use ilhamrhmtkbr\App\Controller\HrController;
use ilhamrhmtkbr\App\Controller\UserController;
use ilhamrhmtkbr\App\Middleware\AuthMiddleware;
use ilhamrhmtkbr\App\Middleware\UrlParameterMiddleware;
use ilhamrhmtkbr\App\Middleware\RoleMiddleware;
use ilhamrhmtkbr\App\Tool\Router;

Router::add('GET', '/', HomeController::class, 'index');

Router::add('GET', '/user/register', UserController::class, 'viewRegister', [AuthMiddleware::class]);
Router::add('GET', '/user/login', UserController::class, 'viewLogin', [AuthMiddleware::class]);
Router::add('GET', '/user/dashboard', UserController::class, 'viewDashboard', [AuthMiddleware::class]);
Router::add('GET', '/user/advance/personal', UserController::class, 'viewPersonal', [AuthMiddleware::class]);
Router::add('GET', '/user/advance/skill', UserController::class, 'viewSkill', [AuthMiddleware::class, UrlParameterMiddleware::class]);
Router::add('GET', '/user/advance/social', UserController::class, 'viewSocial', [AuthMiddleware::class, UrlParameterMiddleware::class]);
Router::add('GET', '/user/profile/education', UserController::class, 'viewEducation', [AuthMiddleware::class, UrlParameterMiddleware::class]);
Router::add('GET', '/user/profile/experience', UserController::class, 'viewExperience', [AuthMiddleware::class, UrlParameterMiddleware::class]);
Router::add('GET', '/user/profile/portfolio', UserController::class, 'viewPortfolio', [AuthMiddleware::class, UrlParameterMiddleware::class]);
Router::add('POST', '/user/register', UserController::class, 'postRegister', [AuthMiddleware::class]);
Router::add('POST', '/user/login', UserController::class, 'postLogin', [AuthMiddleware::class]);
Router::add('POST', '/user/logout', UserController::class, 'doLogout', [AuthMiddleware::class]);
Router::add('POST', '/user/update-name', UserController::class, 'postUpdateName', [AuthMiddleware::class]);
Router::add('POST', '/user/update-email', UserController::class, 'postUpdateEmail', [AuthMiddleware::class]);
Router::add('POST', '/user/update-password', UserController::class, 'postUpdatePassword', [AuthMiddleware::class]);
Router::add('POST', '/user/advance/personal', UserController::class, 'postAdvancePersonal', [AuthMiddleware::class]);
Router::add('POST', '/user/advance/skill', UserController::class, 'postAdvanceSkill', [AuthMiddleware::class]);
Router::add('POST', '/user/advance/social', UserController::class, 'postAdvanceSocial', [AuthMiddleware::class]);
Router::add('POST', '/user/profile/education', UserController::class, 'postProfileEducation', [AuthMiddleware::class]);
Router::add('POST', '/user/profile/experience', UserController::class, 'postProfileExperience', [AuthMiddleware::class]);
Router::add('POST', '/user/profile/portfolio', UserController::class, 'postProfilePortfolio', [AuthMiddleware::class]);
Router::add('DELETE', '/user/advance/skill', UserController::class, 'deleteAdvanceSkill', [AuthMiddleware::class]);
Router::add('DELETE', '/user/advance/social', UserController::class, 'deleteAdvanceSocial', [AuthMiddleware::class]);
Router::add('DELETE', '/user/profile/experience', UserController::class, 'deleteProfileExperience', [AuthMiddleware::class]);
Router::add('DELETE', '/user/profile/education', UserController::class, 'deleteProfileEducation', [AuthMiddleware::class]);
Router::add('DELETE', '/user/profile/portfolio', UserController::class, 'deleteProfilePortfolio', [AuthMiddleware::class]);

Router::add('GET', '/candidate/jobs', CandidateController::class, 'viewJobs', [AuthMiddleware::class]);
Router::add('GET', '/candidate/job', CandidateController::class, 'viewJob', [AuthMiddleware::class, RoleMiddleware::class]);
Router::add('POST', '/candidate/job', CandidateController::class, 'postJob', [AuthMiddleware::class, RoleMiddleware::class]);
Router::add('GET', '/candidate/applied', CandidateController::class, 'viewApplied', [AuthMiddleware::class, RoleMiddleware::class]);

Router::add('GET', '/hr/candidates', HrController::class, 'viewCandidates', [AuthMiddleware::class, RoleMiddleware::class, UrlParameterMiddleware::class]);

Router::run();
