<?php

namespace ilhamrhmtkbr\App\Controller\User;

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\DTO\User\UserLoginRequest;
use ilhamrhmtkbr\App\Exception\ValidationException;
use ilhamrhmtkbr\App\Repository\User\UserRepository;
use ilhamrhmtkbr\App\Service\User\UserService;
use ilhamrhmtkbr\App\Tool\View;

class LoginController
{
    private UserService $userService;

    public function __construct()
    {
        $connection = Database::getConnection();
        $userRepository = new UserRepository($connection);
        $this->userService = new UserService($userRepository);
    }

    public function show()
    {
        View::render('User/Login', [
            'css-file' => 'User/Login',
            'title' => 'Login'
        ]);
    }

    public function login()
    {
        $request = new UserLoginRequest();
        $request->email = $_POST['email'];
        $request->password = $_POST['password'];

        try {
            $this->userService->login($request);
            View::redirect('/dashboard');
        } catch (ValidationException $exception) {
            View::render('User/Login', [
                'css-file' => 'User/Login',
                'title' => 'Login',
                'error' => $exception->getErrors()
            ]);
        }
    }
}
