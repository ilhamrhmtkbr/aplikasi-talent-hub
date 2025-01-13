<?php

namespace ilhamrhmtkbr\App\Middleware;

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\Helper\UrlHelper;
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
        $path = UrlHelper::getPathInfo() ?? '';

        $result = $this->userRepository->findUserLoginRole($user);

        if ($result == null) {
            if (str_contains($path, 'hr') || str_contains($path, 'employee')) {
                View::redirect('/candidate/jobs');
            }
        } else {
            if (str_contains($path, '/')) {
                $fragmentPath = explode('/', $path);
                if ($result == 'HRD') {
                    if (!str_contains($result, strtoupper($fragmentPath[1]))) {
                        View::redirect('/user/dashboard');
                    }
                } else {
                    if (str_contains('hr', $fragmentPath[1])) {
                        View::redirect('/user/dashboard');
                    }
                }
            }
        }
    }
}
