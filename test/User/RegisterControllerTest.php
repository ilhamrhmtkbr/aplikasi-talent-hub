<?php

namespace ilhamrhmtkbr\App\Tool {
    function header(string $value)
    {
        echo $value;
    }
}

namespace ilhamrhmtkbr\Test\HR\User {

    use ilhamrhmtkbr\App\Config\Database;
    use ilhamrhmtkbr\App\Controller\User\RegisterController;
    use ilhamrhmtkbr\App\Domain\User\User;
    use ilhamrhmtkbr\App\Repository\User\UserRepository;
    use PHPUnit\Framework\TestCase;

    class RegisterControllerTest extends TestCase
    {
        private RegisterController $registerController;
        private UserRepository $userRepository;

        public function setUp(): void
        {
            $this->registerController = new RegisterController();

            $this->userRepository = new UserRepository(Database::getConnection());
            $this->userRepository->deleteAll();

            putenv('mode=test');
        }

        public function test_controller_register()
        {
            $this->registerController->show();

            $this->expectOutputRegex("[Register]");
        }

        public function test_controller_register_success()
        {
            $_POST['email'] = 'ilham';
            $_POST['password'] = 'rahasia';
            $_POST['passwordConfirm'] = 'rahasia';

            $this->registerController->register();
            $this->expectOutputRegex("[Location: /login]");
        }

        public function test_controller_register_validation_error()
        {
            $_POST['email'] = '';
            $_POST['password'] = '';
            $_POST['passwordConfirm'] = '';

            $this->registerController->register();

            $this->expectOutputRegex("[Register]");
            $this->expectOutputRegex("[kosong]");
        }

        public function test_controller_register_duplicate()
        {
            $user = new User();
            $user->email = 'ilham@gmail.com';
            $user->password = 'rahasia';

            $this->userRepository->create($user);

            $_POST['email'] = 'ilham@gmail.com';
            $_POST['password'] = 'rahasia';
            $_POST['passwordConfirm'] = 'rahasia';

            $this->registerController->register();

            $this->expectOutputRegex("[Register]");
            $this->expectOutputRegex("[User udah ada]");
        }
    }
}
