<?php

namespace ilhamrhmtkbr\App\Tool {
    function header(string $value)
    {
        echo $value;
    }
}

namespace ilhamrhmtkbr\App\Service\User {
    function setCookie(string $name, string $value)
    {
        echo "$name: $value";
    }
}
