<?php

namespace Nama\NameSpace\Nya\Apa\Controller;

use Nama\NameSpace\Nya\Apa\App\View;

class HomeController
{
    function Index(): void
    {
        $model = [
            'title' => 'Belajar PHP MVC',
            'content' => 'Selamat'
        ];

        View::render('Home/index', $model);
    }

    function hello(): void
    {
        echo "HomeController.hello()";
    }

    function world(): void
    {
        echo "HomeController.world()";
    }

    function login(): void
    {
        $request = [
            "username" => $_POST['username'],
            "password" => $_POST['password']
        ];

        $user = [];

        $response = [
            "message" => "Login Sukses"
        ];
        // kirimkan response ke view
    }
}
