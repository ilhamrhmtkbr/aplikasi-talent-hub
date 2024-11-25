<?php

namespace ilhamrhmtkbr\App\Controller\User;

use ilhamrhmtkbr\App\Tool\View;

class ForgotPasswordController
{
    public function index()
    {
        View::render('User/ForgotPassword', [
            'css-file' => 'User/ForgotPassword',
            'title' => 'Forgot Password'
        ]);
    }
}
