<?php

namespace ilhamrhmtkbr\App\Tool {
    function header(string $header): void
    {
        echo $header;
    }
}

namespace ilhamrhmtkbr\App\Service\User {
    function setCookie(string $name, string $value)
    {
        echo "$name: $value";
    }
}

namespace ilhamrhmtkbr\Test\User {

    use ilhamrhmtkbr\App\Config\Database;
    use ilhamrhmtkbr\App\Controller\User\LoginController;
    use ilhamrhmtkbr\App\Domain\User\User;
    use ilhamrhmtkbr\App\Repository\User\SessionRepository;
    use ilhamrhmtkbr\App\Repository\User\UserRepository;
    use PHPUnit\Framework\TestCase;

    class LoginControllerTest extends TestCase
    {

        private LoginController $loginController;
        private UserRepository $userRepository;
        private SessionRepository $sessionRepository;

        public function setUp(): void
        {
            $this->loginController = new LoginController();

            $connection = Database::getConnection();

            $this->userRepository = new UserRepository($connection);
            $this->userRepository->deleteAll();

            $this->sessionRepository = new SessionRepository($connection);
            $this->sessionRepository->deleteAll();

            putenv('mode=test');
        }

        public function test_user_login_controller_show_form()
        {
            $this->loginController->show();

            $this->expectOutputRegex("[Login]");
        }

        public function test_user_login_controller_success()
        {
            $user = new User();
            $user->email = 'ilham@gmail.com';
            $user->password = password_hash('rahasia', PASSWORD_BCRYPT);

            $this->userRepository->create($user);

            $_POST['email'] = 'ilham@gmail.com';
            $_POST['password'] = 'rahasia';

            $this->loginController->login();
            $this->expectOutputRegex('[Location: /dashboard]');
            $this->expectOutputRegex("[X-IOGM-TALENT-HUB: ]");
        }

        public function test_user_login_controller_validation_error()
        {
            $_POST['email'] = '';
            $_POST['password'] = '';

            $this->loginController->login();
            $this->expectOutputRegex("[kosong]");
        }

        public function test_user_login_controller_wrong_username_or_password()
        {
            $user = new User();
            $user->email = 'ilham@gmail.com';
            $user->password = password_hash('rahasia', PASSWORD_BCRYPT);

            $this->userRepository->create($user);

            $_POST['email'] = 'ilham@gmail.com';
            $_POST['password'] = 'password salah';

            $this->loginController->login();

            $this->expectOutputRegex("[salah]");
        }

        public function test_user_login_controller_member_not_found()
        {
            $user = new User();
            $user->email = 'ilham@gmail.com';
            $user->password = password_hash('rahasia', PASSWORD_BCRYPT);

            $this->userRepository->create($user);

            $_POST['email'] = 'person@gmail.com';
            $_POST['password'] = 'rahasia';

            $this->loginController->login();

            $this->expectOutputRegex("[tidak ditemukan]");
        }
    }
}
