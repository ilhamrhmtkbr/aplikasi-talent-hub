<?php

namespace ilhamrhmtkbr\Test\User;

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\Domain\User\User;
use ilhamrhmtkbr\App\DTO\User\Register\UserRegisterRequest;
use ilhamrhmtkbr\App\Exception\ValidationException;
use ilhamrhmtkbr\App\Repository\User\UserRepository;
use ilhamrhmtkbr\App\Service\User\UserService;
use PHPUnit\Framework\TestCase;

class UserServiceTest extends TestCase
{
    private UserService $userService;
    private UserRepository $userRepository;

    protected function setUp(): void
    {
        $connection = Database::getConnection();
        $this->userRepository = new UserRepository($connection);
        $this->userService = new UserService($this->userRepository);

        $this->userRepository->deleteAll();
    }

    public function test_user_service_register_success()
    {
        $request = new UserRegisterRequest();
        $request->email = 'ilham@rahmat.akbar';
        $request->password = 'rahasia';
        $request->passwordConfirm = 'rahasia';
        $response = $this->userService->register($request);

        self::assertEquals($request->email, $response->user->email);
        self::assertNotEquals($request->password, $response->user->password);
    }

    public function test_user_service_register_failed()
    {
        $this->expectException(ValidationException::class);

        $request = new UserRegisterRequest();
        $request->email = 'ilham@rahmat.akbar';
        $request->password = 'rahasia';
        $this->userService->register($request);
    }

    public function test_user_service_register_duplicate()
    {
        $user = new User();
        $user->email = "ilham@rahmat.akbar";
        $user->password = 'rahasia';

        $this->userRepository->create($user);

        $this->expectException(ValidationException::class);

        $request = new UserRegisterRequest();
        $request->email = 'ilham@rahmat.akbar';
        $request->password = 'rahasia';
        $request->passwordConfirm = 'rahasia';

        $this->userService->register($request);
    }
}
