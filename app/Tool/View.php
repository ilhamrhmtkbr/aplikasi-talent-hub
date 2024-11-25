<?php

namespace ilhamrhmtkbr\App\Tool;

class View
{
    public static function render(string $view, array $data)
    {
        require __DIR__ . '/../View/Components/header.php';
        require __DIR__ . '/../View/Pages/' . $view . '.php';
        require __DIR__ . '/../View/Components/footer.php';
    }

    public static function redirect(string $location)
    {
        header('Location: ' . $location);
        if (getenv('mode') != 'test') {
            exit();
        }
    }
}
