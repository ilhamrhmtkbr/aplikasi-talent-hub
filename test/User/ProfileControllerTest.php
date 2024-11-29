<?php

namespace ilhamrhmtkbr\Test\User;

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\Controller\User\ProfileController;
use ilhamrhmtkbr\App\Domain\User\Session;
use ilhamrhmtkbr\App\Domain\User\User;
use ilhamrhmtkbr\App\Repository\User\SessionRepository;
use ilhamrhmtkbr\App\Repository\User\UserRepository;
use ilhamrhmtkbr\App\Service\User\SessionService;
use PHPUnit\Framework\TestCase;

class ProfileControllerTest extends TestCase
{
    private UserRepository $userRepository;
    private SessionRepository $sessionRepository;
    private ProfileController $profileController;
    private SessionService $sessionService;

    protected function setUp(): void
    {
        $connection = Database::getConnection();
        $this->userRepository = new UserRepository($connection);
        $this->sessionRepository = new SessionRepository($connection);
        $this->profileController = new ProfileController();
        $this->sessionService = new SessionService($this->sessionRepository, $this->userRepository);

        $this->userRepository->deleteAll();
        $this->sessionRepository->deleteAll();
    }

    public function test_profile_controller_update_success()
    {
        $user = new User();
        $user->email = 'ilham@gmail.com';
        $user->password = 'rahasia';
        $newUser = $this->userRepository->create($user);

        $session = new Session();
        $session->id = uniqid();
        $session->user_id = $newUser->id;

        $newSession = $this->sessionRepository->create($session);

        $_COOKIE[SessionService::$COOKIE_NAME] = $newSession->id;

        $newEmail = 'ilham123@gmail.com';

        $_POST['email'] = $newEmail;

        $this->profileController->update();

        $updateUser = $this->sessionService->current();

        self::assertEquals($updateUser->email, $newEmail);
        $this->expectOutputRegex("[$newEmail]");
    }
}
