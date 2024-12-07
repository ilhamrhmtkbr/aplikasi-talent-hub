<?php

namespace ilhamrhmtkbr\App\Middleware;

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\Repository\SessionRepository;
use ilhamrhmtkbr\App\Repository\UserRepository;
use ilhamrhmtkbr\App\Service\SessionService;
use ilhamrhmtkbr\App\Tool\View;

class RoleMiddleware implements Middleware
{
    private SessionService $sessionService;
    private UserRepository $userRepository;

    public function __construct()
    {
        $connection = Database::getConnection();
        $sessionRepository = new SessionRepository($connection);
        $this->userRepository = new UserRepository($connection);
        $this->sessionService = new SessionService($sessionRepository, $this->userRepository);
    }

    public function before(): void
    {
        $user = $this->sessionService->current();
        $path = $_SERVER['PATH_INFO'] ?? '';

        if ($result = $this->userRepository->findUserLoginRole($user) == null) {
            if (strpos('hr', $path) || strpos('employee', $path)) {
                View::redirect('/candidate/jobs');
            }
        } else {
            if (strpos('candidate', $path)) {
                View::redirect("/$result/profile");
            }
        }
    }
}
