<?php

namespace ilhamrhmtkbr\Test\User;

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\Domain\User\Session;
use ilhamrhmtkbr\App\Domain\User\User;
use ilhamrhmtkbr\App\Repository\User\SessionRepository;
use ilhamrhmtkbr\App\Repository\User\UserRepository;
use PHPUnit\Framework\TestCase;

class SessionRepositoryTest extends TestCase
{
    private SessionRepository $sessionRepository;
    private UserRepository $userRepository;

    protected function setUp(): void
    {
        $this->sessionRepository = new SessionRepository(Database::getConnection());
        $this->userRepository = new UserRepository(Database::getConnection());

        $this->sessionRepository->deleteAll();
        $this->userRepository->deleteAll();
    }

    public function test_session_repository_save_success()
    {
        $user = new User();
        $user->email = 'ilham';
        $user->password = 'rahasia';

        $this->userRepository->create($user);
        $user = $this->userRepository->findByParam('ilham');

        $session = new Session();
        $session->id = uniqid();
        $session->user_id = $user->id;

        $this->sessionRepository->create($session);

        $result = $this->sessionRepository->findById($session->id);
        self::assertEquals($session->id, $result->id);
    }

    public function test_session_repository_delete_by_id()
    {
        $user = new User();
        $user->email = 'ilham';
        $user->password = 'rahasia';

        $this->userRepository->create($user);
        $user = $this->userRepository->findByParam('ilham');

        $session = new Session();
        $session->id = uniqid();
        $session->user_id = $user->id;

        $this->sessionRepository->create($session);

        $resultSession = $this->sessionRepository->findById($session->id);
        $this->sessionRepository->deleteById($resultSession->id);

        $result = $this->sessionRepository->findById($session->id);
        self::assertNull($result);
    }

    public function test_session_repository_find_not_found()
    {
        $result = $this->sessionRepository->findById(111);
        self::assertNull($result);
    }
}
