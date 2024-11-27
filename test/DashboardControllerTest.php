<?php

namespace ilhamrhmtkbr\Test;

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\Controller\DashboardController;
use ilhamrhmtkbr\App\Domain\User\Session;
use ilhamrhmtkbr\App\Domain\User\User;
use ilhamrhmtkbr\App\Repository\User\SessionRepository;
use ilhamrhmtkbr\App\Repository\User\UserRepository;
use ilhamrhmtkbr\App\Service\User\SessionService;
use PHPUnit\Framework\TestCase;

class DashboardControllerTest extends TestCase
{

    private DashboardController $dashboardController;
    private UserRepository $userRepository;
    private SessionRepository $sessionRepository;

    protected function setUp(): void
    {
        $this->dashboardController = new DashboardController();
        $this->sessionRepository = new SessionRepository(Database::getConnection());
        $this->userRepository = new UserRepository(Database::getConnection());

        $this->sessionRepository->deleteAll();
        $this->userRepository->deleteAll();
    }

    public function test_guest()
    {
        $this->dashboardController->dashboard();
        $this->expectOutputRegex("[Homepage]");
    }

    public function test_user_login()
    {
        $user = new User();
        $user->email = 'test@gmail';
        $user->password = 'rahasia';
        $this->userRepository->create($user);

        $session = new Session();
        $session->id = uniqid();
        $session->user_id = $user->id;
        $this->sessionRepository->create($session);

        $_COOKIE[SessionService::$COOKIE_NAME] = $session->id;

        $this->dashboardController->dashboard();
        $this->expectOutputRegex("[test@gmail]");
    }
}
