<?php

namespace ilhamrhmtkbr\Test\User;

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\Domain\User\Session;
use ilhamrhmtkbr\App\Domain\User\User;
use ilhamrhmtkbr\App\DTO\User\UserLoginRequest;
use ilhamrhmtkbr\App\DTO\User\UserPasswordUpdateRequest;
use ilhamrhmtkbr\App\DTO\User\UserProfileUpdateRequest;
use ilhamrhmtkbr\App\DTO\User\UserRegisterRequest;
use ilhamrhmtkbr\App\Exception\ValidationException;
use ilhamrhmtkbr\App\Repository\User\SessionRepository;
use ilhamrhmtkbr\App\Repository\User\UserRepository;
use ilhamrhmtkbr\App\Service\User\SessionService;
use ilhamrhmtkbr\App\Service\User\UserService;
use PHPUnit\Framework\TestCase;

class ServiceTest extends TestCase
{
    private UserService $userService;
    private UserRepository $userRepository;
    private SessionRepository $sessionRepository;
    private SessionService $sessionService;

    protected function setUp(): void
    {
        $connection = Database::getConnection();
        $this->userRepository = new UserRepository($connection);
        $this->sessionRepository = new SessionRepository($connection);
        $this->sessionService = new SessionService($this->sessionRepository, $this->userRepository);
        $this->userService = new UserService($this->userRepository, $this->sessionService);

        $this->userRepository->deleteAll();
        $this->sessionRepository->deleteAll();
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

    public function test_user_service_login_not_found()
    {
        $request = new UserLoginRequest();
        $request->email = 'not@found';
        $request->password = 'not-found';

        $this->expectException(ValidationException::class);

        $this->userService->login($request);
    }

    public function test_user_service_login_wrong_password()
    {
        $user = new User();
        $user->email = 'test@test.test';
        $user->password = password_hash('test1', PASSWORD_BCRYPT);

        $this->expectException(ValidationException::class);

        $request = new UserLoginRequest();
        $request->email = 'test@test.test';
        $request->password = 'test2';

        $this->userService->login($request);
    }

    public function test_user_service_login_not_success()
    {
        $user = new User();
        $user->email = 'test@test.test';
        $user->password = password_hash('test1', PASSWORD_BCRYPT);

        $this->expectException(ValidationException::class);

        $request = new UserLoginRequest();
        $request->email = 'test@test.test';
        $request->password = 'test1';

        $response = $this->userService->login($request);
        self::assertTrue($request->email, $response->user->email);
    }

    public function test_user_service_update_success()
    {
        $user = new User();
        $user->email = 'ilham@rahmat.akbar';
        $user->password = 'rahasia';
        $newUser = $this->userRepository->create($user);

        $session = new Session();
        $session->id = uniqid();
        $session->user_id = $newUser->id;

        $this->sessionRepository->create($session);

        $_COOKIE[SessionService::$COOKIE_NAME] = $session->id;

        $request = new UserProfileUpdateRequest();
        $request->id = $newUser->id;
        $request->email = 'ilham123';

        $this->userService->updateProfile($request);

        $result = $this->userRepository->findByParam($user->id, 'id');

        self::assertEquals($result->email, $request->email);
    }

    public function test_user_service_update_validation_error()
    {
        $this->expectException(ValidationException::class);

        $request = new UserProfileUpdateRequest();
        $request->email = "";

        $this->userService->updateProfile($request);
    }

    public function test_user_service_update_password_success()
    {
        $user = new User();
        $user->email = 'ilham@rahmat.akbar';
        $user->password = password_hash('rahasia', PASSWORD_BCRYPT);
        $newUser = $this->userRepository->create($user);

        $session = new Session();
        $session->id = uniqid();
        $session->user_id = $newUser->id;

        $this->sessionRepository->create($session);

        $_COOKIE[SessionService::$COOKIE_NAME] = $session->id;

        $request = new UserPasswordUpdateRequest();
        $request->id = $newUser->id;
        $request->oldPassword = 'rahasia';
        $request->newPassword = '123123';

        $this->userService->updatePassword($request);

        $result = $this->userRepository->findByParam($request->id, 'id');

        self::assertTrue(password_verify($request->newPassword, $result->password));
    }

    public function test_user_service_update_password_validation_error()
    {
        $this->expectException(ValidationException::class);

        $user = new User();
        $user->email = 'ilham@rahmat.akbar';
        $user->password = password_hash('rahasia', PASSWORD_BCRYPT);
        $newUser = $this->userRepository->create($user);

        $session = new Session();
        $session->id = uniqid();
        $session->user_id = $newUser->id;

        $this->sessionRepository->create($session);

        $_COOKIE[SessionService::$COOKIE_NAME] = $session->id;

        $request = new UserPasswordUpdateRequest();
        $request->id = $newUser->id;
        $request->oldPassword = '';
        $request->newPassword = '';

        $this->userService->updatePassword($request);
    }

    public function test_user_service_update_password_wrong_old_password()
    {
        $this->expectException(ValidationException::class);

        $user = new User();
        $user->email = 'ilham@rahmat.akbar';
        $user->password = password_hash('rahasia', PASSWORD_BCRYPT);
        $newUser = $this->userRepository->create($user);

        $session = new Session();
        $session->id = uniqid();
        $session->user_id = $newUser->id;

        $this->sessionRepository->create($session);

        $_COOKIE[SessionService::$COOKIE_NAME] = $session->id;

        $request = new UserPasswordUpdateRequest();
        $request->id = $newUser->id;
        $request->oldPassword = 'salah old password';
        $request->newPassword = '123123';

        $this->userService->updatePassword($request);
    }
}
