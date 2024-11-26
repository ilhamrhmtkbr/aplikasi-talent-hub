<?php

namespace ilhamrhmtkbr\App\Service\User {
    function setCookie(string $name, string $value)
    {
        echo "$name: $value";
    }
}

namespace ilhamrhmtkbr\Test\User {

    use ilhamrhmtkbr\App\Config\Database;
    use ilhamrhmtkbr\App\Domain\User\Session;
    use ilhamrhmtkbr\App\Domain\User\User;
    use ilhamrhmtkbr\App\Repository\User\SessionRepository;
    use ilhamrhmtkbr\App\Repository\User\UserRepository;
    use ilhamrhmtkbr\App\Service\User\SessionService;
    use PHPUnit\Framework\TestCase;

    class SessionServiceTest extends TestCase
    {
        private SessionService $sessionService;
        private SessionRepository $sessionRepository;
        private UserRepository $userRepository;
        private User $newUser;

        public function setUp(): void
        {
            $this->userRepository = new UserRepository(Database::getConnection());
            $this->sessionRepository = new SessionRepository(Database::getConnection());
            $this->sessionService = new SessionService($this->sessionRepository, $this->userRepository);

            $this->userRepository->deleteAll();
            $this->sessionRepository->deleteAll();

            $user = new User();
            $user->email = 'ilham@gmail.com';
            $user->password = 'rahasia';

            $this->newUser = $this->userRepository->create($user);
        }

        public function test_session_service_create()
        {
            $session = $this->sessionService->create($this->newUser->id);

            $this->expectOutputRegex("[X-IOGM-TALENT-HUB: $session->id]");
            $result = $this->sessionRepository->findById($session->id);

            self::assertEquals($this->newUser->id, $result->user_id);
        }

        public function test_session_service_destroy()
        {
            $session = new Session();
            $session->id = uniqid();
            $session->user_id = $this->newUser->id;

            $this->sessionRepository->create($session);
            $_COOKIE[SessionService::$COOKIE_NAME] = $session->id;

            $this->sessionService->destroy();
            $this->expectOutputRegex("[X-IOGM-TALENT-HUB: ]");

            $result = $this->sessionRepository->findById($session->id);
            self::assertNull($result);
        }

        public function test_session_service_current()
        {
            $session = new Session();
            $session->id = uniqid();
            $session->user_id = $this->newUser->id;

            $this->sessionRepository->create($session);
            $_COOKIE[SessionService::$COOKIE_NAME] = $session->id;

            $user = $this->sessionService->current();

            self::assertEquals($session->user_id, $user->id);
        }
    }
}
