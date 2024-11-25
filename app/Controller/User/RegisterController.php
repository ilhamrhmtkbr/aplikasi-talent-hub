<?php

namespace ilhamrhmtkbr\App\Controller\User;

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\DTO\User\Register\UserRegisterRequest;
use ilhamrhmtkbr\App\Exception\ValidationException;
use ilhamrhmtkbr\App\Repository\User\UserRepository;
use ilhamrhmtkbr\App\Service\User\UserService;
use ilhamrhmtkbr\App\Tool\View;

class RegisterController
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
        View::render('User/Register', [
            'css-file' => 'User/Register',
            'title' => 'Register'
        ]);
    }

    public function register()
    {
        $request = new UserRegisterRequest();
        $request->email = $_POST['email'];
        $request->password = $_POST['password'];
        $request->passwordConfirm = $_POST['passwordConfirm'];

        try {
            $this->userService->register($request);
            View::redirect('/login');
        } catch (ValidationException $exception) {
            View::render('User/Register', [
                'css-file' => 'User/Register',
                'title' => 'Register',
                'error' => $exception->getErrors()
            ]);
        }
    }
}
