<?php

namespace ilhamrhmtkbr\App\Controller;

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\DTO\User\LoginRequest;
use ilhamrhmtkbr\App\DTO\User\UpdatePasswordRequest;
use ilhamrhmtkbr\App\DTO\User\UpdateProfileRequest;
use ilhamrhmtkbr\App\DTO\User\RegisterRequest;
use ilhamrhmtkbr\App\DTO\User\UpdateImageRequest;
use ilhamrhmtkbr\App\DTO\User\UpdatePhoneRequest;
use ilhamrhmtkbr\App\Exception\UploadImageException;
use ilhamrhmtkbr\App\Exception\ValidationException;
use ilhamrhmtkbr\App\Helper\BadgeWithCloseHelper;
use ilhamrhmtkbr\App\Helper\RoleHelper;
use ilhamrhmtkbr\App\Repository\SessionRepository;
use ilhamrhmtkbr\App\Repository\UserRepository;
use ilhamrhmtkbr\App\Service\SessionService;
use ilhamrhmtkbr\App\Service\UserService;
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
        View::render('User/Register', pageTitle: 'Register', isNeedSessionFlash: true);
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
            $errorData = BadgeWithCloseHelper::setBadgeData('danger', $exception->getErrors()['badge'] ?? null, 'error-register');
            $sessionFlash = ['badge' => $errorData, 'errors' => $exception->getErrors()];
            View::redirect('/register')->withSessionFlash($sessionFlash);
        }
    }

    public function viewLogin()
    {
        View::render('User/Login', pageTitle: 'Login', isNeedSessionFlash: true);
    }

    public function postLogin()
    {
        $request = new LoginRequest();
        $request->email = $_POST['email'];
        $request->password = $_POST['password'];

        try {
            $response = $this->userService->login($request);
            $this->sessionService->create($response->user->id);
            View::redirect('/user/profile');
        } catch (ValidationException $exception) {
            $errorData = BadgeWithCloseHelper::setBadgeData('danger', $exception->getErrors()['badge'] ?? null, 'error-login');
            $sessionFlash = ['badge' => $errorData, 'errors' => $exception->getErrors()];
            View::redirect('/user/login')->withSessionFlash($sessionFlash);
        }
    }

    public function doLogout()
    {
        $this->sessionService->destroy();
        View::redirect('/user/login');
    }

    public function viewProfile()
    {
        $user = $this->sessionService->current();

        View::render(RoleHelper::getRoleName($user->role_id) . '/Profile', $user, 'Profile', true, true, isNeedJsScriptForInputImage: true);
    }

    public function updateImage()
    {
        $request = new UpdateImageRequest();
        $request->file = $_FILES['image'];

        try {
            $this->userService->updateImage($request);
            $successAlert = BadgeWithCloseHelper::setBadgeData('success', 'Update image success', 'success-update-image');
            $sessionFlash = ['badge' => $successAlert];
            View::redirect('/user/profile')->withSessionFlash($sessionFlash);
        } catch (UploadImageException $exception) {
            View::redirect('/user/profile')->withSessionFlash(['errors' => $exception->getErrors()]);
        }
    }

    public function updateEmail()
    {
        $request = new UpdateProfileRequest();
        $request->email = $_POST['email'];

        try {
            $this->userService->updateEmail($request);
            $successAlert = BadgeWithCloseHelper::setBadgeData('success', 'Update image success', 'success-update-email');
            $sessionFlash = ['badge' => $successAlert];
            View::withSessionFlash($sessionFlash)->redirect('/user/profile');
        } catch (ValidationException $exception) {
            View::redirect('/user/profile')->withSessionFlash(['errors' => $exception->getErrors()]);
        }
    }

    public function updatePassword()
    {
        $request = new UpdatePasswordRequest();
        $request->oldPassword = $_POST['oldPassword'];
        $request->newPassword = $_POST['newPassword'];

        try {
            $this->userService->updatePassword($request);
            $successAlert = BadgeWithCloseHelper::setBadgeData('success', 'Update password success', 'success-update-password');
            $sessionFlash = ['badge' => $successAlert];
            View::withSessionFlash($sessionFlash)->redirect('/user/profile');
        } catch (ValidationException $exception) {
            $errorData = BadgeWithCloseHelper::setBadgeData('danger', $exception->getErrors()['badge'] ?? null, 'error-update-password');
            $sessionFlash = ['badge' => $errorData, 'errors' => $exception->getErrors()];
            View::redirect('/user/profile')->withSessionFlash($sessionFlash);
        }
    }

    public function updatePhone()
    {
        $request = new UpdatePhoneRequest();
        $request->phone = $_POST['phone'];

        try {
            $this->userService->updatePhone($request);
            $successAlert = BadgeWithCloseHelper::setBadgeData('success', 'Update phone number success', 'success-update-phone');
            $sessionFlash = ['badge' => $successAlert];
            View::withSessionFlash($sessionFlash)->redirect('/user/profile');
        } catch (ValidationException $exception) {
            $errorData = BadgeWithCloseHelper::setBadgeData('danger', $exception->getErrors()['badge'] ?? null, 'error-update-phone');
            $sessionFlash = ['badge' => $errorData, 'errors' => $exception->getErrors()];
            View::redirect('/user/profile')->withSessionFlash($sessionFlash);
        }
    }
}
