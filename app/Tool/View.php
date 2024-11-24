<?php

namespace ilhamrhmtkbr\App\Tool;

class View
{
    public static function render(string $view, array $model)
    {
        require __DIR__ . '/../View/' . $view . '.php';
    }
}
