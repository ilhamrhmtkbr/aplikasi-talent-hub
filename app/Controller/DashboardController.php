<?php

namespace ilhamrhmtkbr\App\Controller;

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\Repository\User\SessionRepository;
use ilhamrhmtkbr\App\Repository\User\UserRepository;
use ilhamrhmtkbr\App\Service\User\SessionService;
use ilhamrhmtkbr\App\Tool\View;

class DashboardController
{
    private SessionService $sessionService;

    public function __construct()
    {
        $connection = Database::getConnection();
        $sessionRepository = new SessionRepository($connection);
        $userRepository = new UserRepository($connection);
        $this->sessionService = new SessionService($sessionRepository, $userRepository);
    }

    function dashboard()
    {
        $user = $this->sessionService->current();
        if ($user == null) {
            View::render('HomepageApp', [
                'title' => 'Homepage'
            ]);
        } else {
            View::render('HR/Dashboard', [
                'title' => 'Dashboard',
                'user' => $user
            ]);
        }
    }
}
