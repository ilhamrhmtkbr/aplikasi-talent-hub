<?php

namespace ilhamrhmtkbr\App\Controller\User;

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\DTO\User\UserLoginRequest;
use ilhamrhmtkbr\App\Exception\ValidationException;
use ilhamrhmtkbr\App\Repository\User\SessionRepository;
use ilhamrhmtkbr\App\Repository\User\UserRepository;
use ilhamrhmtkbr\App\Service\User\SessionService;
use ilhamrhmtkbr\App\Service\User\UserService;
use ilhamrhmtkbr\App\Tool\View;

class LoginController
{
    private UserService $userService;
    private SessionService $sessionService;
    private SessionRepository $sessionRepository;

    public function __construct()
    {
        $connection = Database::getConnection();
        $userRepository = new UserRepository($connection);
        $this->sessionRepository = new SessionRepository($connection);
        $this->sessionService = new SessionService($this->sessionRepository, $userRepository);
        $this->userService = new UserService($userRepository, $this->sessionService);
    }

    public function show()
    {
        View::render('User/Login', [
            'title' => 'Login'
        ]);
    }

    public function login()
    {
        $request = new UserLoginRequest();
        $request->email = $_POST['email'];
        $request->password = $_POST['password'];

        try {
            $response = $this->userService->login($request);

            $this->sessionService->create($response->user->id);

            View::redirect('/dashboard');
        } catch (ValidationException $exception) {
            View::render('User/Login', [
                'title' => 'Login',
                'error' => $exception->getErrors()
            ]);
        }
    }

    public function logout()
    {
        $this->sessionService->destroy();
        View::redirect('/login');
    }
}
