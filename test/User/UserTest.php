<?php

namespace ilhamrhmtkbr\Test\User;

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\Domain\User\User;
use ilhamrhmtkbr\App\Repository\User\UserRepository;
use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    private UserRepository $userRepository;

    protected function setUp(): void
    {
        $this->userRepository = new UserRepository(Database::getConnection());
        $this->userRepository->deleteAll();
    }

    public function test_save_success()
    {
        $user = new User();
        $user->id = 1;
        $user->email = 'ilham@gmail.com';
        $user->password = password_hash('rahasia', PASSWORD_BCRYPT);
        $this->userRepository->create($user);

        $result = $this->userRepository->findById($user->id);

        self::assertEquals($user->id, $result->id);
    }

    public function test_find_by_id_not_found()
    {
        $user = $this->userRepository->findById(123);
        self::assertNull($user);
    }
}
