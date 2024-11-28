<?php

namespace ilhamrhmtkbr\App\Tool {
    function header(string $value)
    {
        echo $value;
    }
}

namespace ilhamrhmtkbr\Test\User {

    use ilhamrhmtkbr\App\Config\Database;
    use ilhamrhmtkbr\App\Domain\User\Session;
    use ilhamrhmtkbr\App\Domain\User\User;
    use ilhamrhmtkbr\App\Middleware\AuthMiddleware;
    use ilhamrhmtkbr\App\Repository\User\SessionRepository;
    use ilhamrhmtkbr\App\Repository\User\UserRepository;
    use ilhamrhmtkbr\App\Service\User\SessionService;
    use PHPUnit\Framework\TestCase;

    class AuthMiddlewareTest extends TestCase
    {
        private AuthMiddleware $middleware;
        private UserRepository $userRepository;
        private SessionRepository $sessionRepository;

        protected function setUp(): void
        {
            $this->middleware = new AuthMiddleware();
            putenv("mode=test");

            $this->userRepository = new UserRepository(Database::getConnection());
            $this->sessionRepository = new SessionRepository(Database::getConnection());

            $this->sessionRepository->deleteAll();
            $this->userRepository->deleteAll();
        }

        public function test_auth_middleware_guest()
        {
            $this->middleware->before();

            $this->expectOutputRegex("[/login]");
        }

        public function test_auth_middleware_login_user()
        {
            $user = new User();
            $user->email = 'ilham';
            $user->password = 'rahasia';

            $this->userRepository->create($user);

            $session = new Session();
            $session->id = uniqid();
            $session->user_id = $user->id;
            $this->sessionRepository->create($session);

            $_COOKIE[SessionService::$COOKIE_NAME] = $session->id;

            $this->middleware->before();

            $this->expectOutputString("");
        }
    }
}
