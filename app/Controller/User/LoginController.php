<?php

namespace ilhamrhmtkbr\App\Controller\User;

use ilhamrhmtkbr\App\Tool\View;

class LoginController
{
    public function index()
    {
        View::render('User/Login', [
            'css-file' => 'User/Login',
            'title' => 'Login'
        ]);
    }

    public function login() {}
}
