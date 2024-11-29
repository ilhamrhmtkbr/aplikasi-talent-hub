<?php


namespace ilhamrhmtkbr\Test\User;

require_once __DIR__ . '/../helper.php';

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\Controller\User\UserController;
use ilhamrhmtkbr\App\Domain\User\Session;
use ilhamrhmtkbr\App\Domain\User\User;
use ilhamrhmtkbr\App\Repository\User\SessionRepository;
use ilhamrhmtkbr\App\Repository\User\UserRepository;
use ilhamrhmtkbr\App\Service\User\SessionService;
use PHPUnit\Framework\TestCase;

class UserControllerTest extends TestCase
{
    private UserRepository $userRepository;
    private SessionRepository $sessionRepository;
    private UserController $userController;
    private SessionService $sessionService;

    protected function setUp(): void
    {
        $connection = Database::getConnection();
        $this->userRepository = new UserRepository($connection);
        $this->sessionRepository = new SessionRepository($connection);
        $this->userController = new UserController();
        $this->sessionService = new SessionService($this->sessionRepository, $this->userRepository);

        $this->userRepository->deleteAll();
        $this->sessionRepository->deleteAll();
        putenv("mode=test");
    }

    public function test_user_controller_register()
    {
        $_POST['email'] = 'ilham@gmail.com';
        $_POST['password'] = 'rahasia';
        $_POST['passwordConfirm'] = 'rahasia';

        $this->userController->postRegister();
        $this->expectOutputRegex("[Location: /login]");
    }

    public function test_user_controller_login()
    {
        $user = new User();
        $user->email = 'ilham@gmail.com';
        $user->password = password_hash('rahasia', PASSWORD_BCRYPT);
        $this->userRepository->create($user);

        $_POST['email'] = 'ilham@gmail.com';
        $_POST['password'] = 'rahasia';
        $this->userController->postLogin();
        $this->expectOutputRegex("[Location: /profile]");
    }

    public function test_user_controller_logout()
    {
        $user = new User();
        $user->email = 'ilham@gmail.com';
        $user->password = '123';
        $this->userRepository->create($user);

        $session = new Session();
        $session->id = uniqid();
        $session->user_id = $user->id;

        $this->sessionRepository->create($session);

        $_COOKIE[SessionService::$COOKIE_NAME] = $session->id;

        $this->userController->doLogout();

        $this->expectOutputRegex("[Location: /login]");
        $this->expectOutputRegex("[X-IOGM-TALENT-HUB: ]");
    }

    public function test_user_controller_update_email()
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

        $this->userController->updateEmail();

        $updateUser = $this->sessionService->current();

        self::assertEquals($updateUser->email, $newEmail);
        $this->expectOutputRegex("[$newEmail]");
    }

    public function test_user_controller_update_password()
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
        $newPassword = 'rahasia123';
        $_POST['newPassword'] = $newPassword;

        $this->userController->updatePassword();

        $updateUser = $this->sessionService->current();

        $this->expectOutputRegex("[Hub]");
        $this->assertTrue(password_verify($newPassword, $updateUser->password));
    }
}
