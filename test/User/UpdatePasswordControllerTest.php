<?php

namespace ilhamrhmtkbr\Test\User;

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\Controller\User\ForgotPasswordController;
use ilhamrhmtkbr\App\Domain\User\Session;
use ilhamrhmtkbr\App\Domain\User\User;
use ilhamrhmtkbr\App\Repository\User\SessionRepository;
use ilhamrhmtkbr\App\Repository\User\UserRepository;
use ilhamrhmtkbr\App\Service\User\SessionService;
use PHPUnit\Framework\TestCase;

class UpdatePasswordControllerTest extends TestCase
{
    private ForgotPasswordController $forgotPasswordController;
    private UserRepository $userRepository;
    private SessionRepository $sessionRepository;

    public function setUp(): void
    {
        $this->forgotPasswordController = new ForgotPasswordController();

        $connection = Database::getConnection();

        $this->userRepository = new UserRepository($connection);
        $this->userRepository->deleteAll();

        $this->sessionRepository = new SessionRepository($connection);
        $this->sessionRepository->deleteAll();
    }

    public function test_update_password_controller_success()
    {
        $user = new User();
        $user->email = 'ilham@gmail.com';
        $user->password = password_hash('rahasia', PASSWORD_BCRYPT);
        $newUser = $this->userRepository->create($user);

        $session = new Session();
        $session->id = uniqid();
        $session->user_id = $newUser->id;

        $newSession = $this->sessionRepository->create($session);

        $_COOKIE[SessionService::$COOKIE_NAME] = $newSession->id;

        $_POST['oldPassword'] = 'rahasia';
        $_POST['newPassword'] = '123123';

        $result = $this->forgotPasswordController->updatePassword();

        self::assertEquals('ok', $result);
    }
}
