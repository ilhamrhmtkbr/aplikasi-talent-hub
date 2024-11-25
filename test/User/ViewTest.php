<?php

namespace ilhamrhmtkbr\Test\User;

use ilhamrhmtkbr\App\Tool\View;
use PHPUnit\Framework\TestCase;

class ViewTest extends TestCase
{
    public function test_render()
    {
        View::render('User/Login', [
            'css-file' => 'User/Login',
            'title' => 'Login'
        ]);

        $this->expectOutputRegex('[html]');
        $this->expectOutputRegex('[body]');
        $this->expectOutputRegex('[Login]');
    }
}
