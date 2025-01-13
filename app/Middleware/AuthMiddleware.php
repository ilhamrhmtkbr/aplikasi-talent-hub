<?php

namespace ilhamrhmtkbr\App\Middleware;

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\Helper\UrlHelper;
use ilhamrhmtkbr\App\Repository\SessionRepository;
use ilhamrhmtkbr\App\Repository\UserRepository;
use ilhamrhmtkbr\App\Service\SessionService;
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
        $path = UrlHelper::getPathInfo() ?? '';

        if (preg_match("[/user/login]", $path) || preg_match("[/user/register]", $path) || preg_match("[/user/forgot-password]", $path)) {
            if ($user != null) {
                View::redirect('/user/dashboard');
            }
        } else {
            if ($user == null) {
                View::redirect('/user/login');
            }
        }
    }
}
