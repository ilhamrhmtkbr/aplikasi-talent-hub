<?php

namespace ilhamrhmtkbr\Test\User;

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\Domain\User\User;
use ilhamrhmtkbr\App\Repository\User\UserRepository;
use PHPUnit\Framework\TestCase;

class UserRepositoryTest extends TestCase
{
    private UserRepository $userRepository;

    protected function setUp(): void
    {
        $this->userRepository = new UserRepository(Database::getConnection());
        $this->userRepository->deleteAll();
    }

    public function test_user_repository_save_success()
    {
        $user = new User();
        $user->email = 'ilham@gmail.com';
        $user->password = password_hash('rahasia', PASSWORD_BCRYPT);
        $this->userRepository->create($user);

        $result = $this->userRepository->findByEmail($user->email);

        self::assertEquals($user->email, $result->email);
    }

    public function test_user_repository_find_by_id_not_found()
    {
        $user = $this->userRepository->findByEmail('123');
        self::assertNull($user);
    }
}
