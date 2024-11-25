<?php

namespace ilhamrhmtkbr\App\Controller\User;

use ilhamrhmtkbr\App\Tool\View;

class RegisterController
{
    public function index()
    {
        View::render('User/Register', [
            'css-file' => 'User/Register',
            'title' => 'Register'
        ]);
    }
}
