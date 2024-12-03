<?php

namespace ilhamrhmtkbr\App\Controller;

use ilhamrhmtkbr\App\Tool\View;

class HomeController
{
    public function index()
    {
        View::render();
    }
}
