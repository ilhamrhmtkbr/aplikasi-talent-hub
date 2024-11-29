<?php

namespace ilhamrhmtkbr\App\Middleware;

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\Repository\User\SessionRepository;
use ilhamrhmtkbr\App\Repository\User\UserRepository;
use ilhamrhmtkbr\App\Service\User\SessionService;
use ilhamrhmtkbr\App\Service\User\UserService;
use ilhamrhmtkbr\App\Tool\View;

class AuthMiddleware implements Middleware
{

    private SessionService $sessionService;

    public function __construct()
    {
        $sessionRepository = new SessionRepository(Database::getConnection());
        $userRepository = new UserRepository(Database::getConnection());
        $this->sessionService = new SessionService($sessionRepository, $userRepository);
    }

    public function before(): void
    {
        $user = $this->sessionService->current();
        $path = $_SERVER['PATH_INFO'] ?? '';

        if (preg_match("[/login]", $path) || preg_match("[/register]", $path) || preg_match("[/forgot-password]", $path)) {
            if ($user != null) {
                View::redirect('/profile');
            }
        } else {
            if ($user == null) {
                View::redirect('/login');
            }
        }
    }
}
