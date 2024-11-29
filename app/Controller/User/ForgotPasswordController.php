<?php

namespace ilhamrhmtkbr\App\Controller\User;

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\DTO\User\UserPasswordUpdateRequest;
use ilhamrhmtkbr\App\Exception\ValidationException;
use ilhamrhmtkbr\App\Repository\User\SessionRepository;
use ilhamrhmtkbr\App\Repository\User\UserRepository;
use ilhamrhmtkbr\App\Service\User\SessionService;
use ilhamrhmtkbr\App\Service\User\UserService;
use ilhamrhmtkbr\App\Tool\View;

class ForgotPasswordController
{
    private SessionService $sessionService;
    private UserService $userService;

    public function __construct()
    {
        $connection = Database::getConnection();
        $userRepository = new UserRepository($connection);
        $sessionRepository = new SessionRepository($connection);
        $this->sessionService = new SessionService($sessionRepository, $userRepository);
        $this->userService = new UserService($userRepository, $this->sessionService);
    }

    public function index()
    {
        View::render('User/ForgotPassword', [
            'css-file' => 'User/ForgotPassword',
            'title' => 'Forgot Password'
        ]);
    }

    public function updatePassword()
    {
        $request = new UserPasswordUpdateRequest();
        $request->oldPassword = $_POST['oldPassword'];
        $request->newPassword = $_POST['newPassword'];

        try {
            $this->userService->updatePassword($request);

            return 'ok';
        } catch (ValidationException $exception) {
            var_dump($exception->getErrors());
        }
    }
}
