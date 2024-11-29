<?php

namespace ilhamrhmtkbr\App\Controller\User;

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\DTO\User\LoginRequest;
use ilhamrhmtkbr\App\DTO\User\UpdatePasswordRequest;
use ilhamrhmtkbr\App\DTO\User\UpdateProfileRequest;
use ilhamrhmtkbr\App\DTO\User\RegisterRequest;
use ilhamrhmtkbr\App\Exception\ValidationException;
use ilhamrhmtkbr\App\Repository\User\SessionRepository;
use ilhamrhmtkbr\App\Repository\User\UserRepository;
use ilhamrhmtkbr\App\Service\User\SessionService;
use ilhamrhmtkbr\App\Service\User\UserService;
use ilhamrhmtkbr\App\Tool\View;

class UserController
{
    private UserService $userService;
    private SessionService $sessionService;

    public function __construct()
    {
        $connection = Database::getConnection();
        $userRepository = new UserRepository($connection);
        $sessionRepository = new SessionRepository($connection);
        $this->sessionService = new SessionService($sessionRepository, $userRepository);
        $this->userService = new UserService($userRepository, $this->sessionService);
    }

    public function viewRegister()
    {
        View::render('User/Register', [
            'title' => 'Register'
        ]);
    }

    public function postRegister()
    {
        $request = new RegisterRequest();
        $request->email = $_POST['email'];
        $request->password = $_POST['password'];
        $request->passwordConfirm = $_POST['passwordConfirm'];

        try {
            $this->userService->register($request);
            View::redirect('/login');
        } catch (ValidationException $exception) {
            View::render('User/Register', [
                'title' => 'Register',
                'error' => $exception->getErrors()
            ]);
        }
    }

    public function viewLogin()
    {
        View::render('User/Login', [
            'title' => 'Login'
        ]);
    }

    public function postLogin()
    {
        $request = new LoginRequest();
        $request->email = $_POST['email'];
        $request->password = $_POST['password'];

        try {
            $response = $this->userService->login($request);
            $this->sessionService->create($response->user->id);
            View::redirect('/profile');
        } catch (ValidationException $exception) {
            View::render('User/Login', [
                'title' => 'Login',
                'error' => $exception->getErrors()
            ]);
        }
    }

    public function doLogout()
    {
        $this->sessionService->destroy();
        View::redirect('/login');
    }

    public function viewProfile()
    {
        $user = $this->sessionService->current();
        $this->userService->checkRoleAndRedirectToProfile($user->role_id, $user);
    }

    public function updateEmail()
    {
        $request = new UpdateProfileRequest();
        $request->email = $_POST['email'];
        $user = $this->sessionService->current();

        try {
            $this->userService->updateEmail($request);
            $user = $this->sessionService->current();
            $this->userService->checkRoleAndRedirectToProfile($user->role_id, $user);
        } catch (ValidationException $exception) {
            $this->userService->checkRoleAndRedirectToProfile($user->role_id, $user, $exception->getErrors());
        }
    }

    public function updatePassword()
    {
        $request = new UpdatePasswordRequest();
        $request->oldPassword = $_POST['oldPassword'];
        $request->newPassword = $_POST['newPassword'];
        $user = $this->sessionService->current();

        try {
            $this->userService->updatePassword($request);
            $this->userService->checkRoleAndRedirectToProfile($user->role_id, $user);
        } catch (ValidationException $exception) {
            $this->userService->checkRoleAndRedirectToProfile($user->role_id, $user, $exception->getErrors());
        }
    }
}
