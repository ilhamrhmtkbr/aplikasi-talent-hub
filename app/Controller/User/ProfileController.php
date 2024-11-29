<?php

namespace ilhamrhmtkbr\App\Controller\User;

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\DTO\User\UserProfileUpdateRequest;
use ilhamrhmtkbr\App\Exception\ValidationException;
use ilhamrhmtkbr\App\Repository\User\SessionRepository;
use ilhamrhmtkbr\App\Repository\User\UserRepository;
use ilhamrhmtkbr\App\Service\User\SessionService;
use ilhamrhmtkbr\App\Service\User\UserService;
use ilhamrhmtkbr\App\Tool\View;

class ProfileController
{
    private SessionService $sessionService;
    private UserService $userService;

    public function __construct()
    {
        $userRepository = new UserRepository(Database::getConnection());
        $sessionRepository = new SessionRepository(Database::getConnection());
        $this->sessionService = new SessionService($sessionRepository, $userRepository);
        $this->userService = new UserService($userRepository, $this->sessionService);
    }

    public function show()
    {
        View::render(
            'User/Profile',
            [
                'title' => 'Profile',
                'user' => $this->sessionService->current()
            ]
        );
    }

    public function update()
    {
        $request = new UserProfileUpdateRequest();
        $request->email = $_POST['email'];

        try {
            $this->userService->updateProfile($request);
            View::render(
                'User/Profile',
                [
                    'title' => 'Profile',
                    'user' => $this->sessionService->current()
                ]
            );
        } catch (ValidationException $exception) {
            View::render(
                'User/Profile',
                [
                    'title' => 'Profile',
                    'user' => $this->sessionService->current(),
                    'errors' => $exception->getErrors()
                ]
            );
        }
    }
}
