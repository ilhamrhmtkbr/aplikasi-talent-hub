<?php

namespace ilhamrhmtkbr\App\DTO\User;

class RegisterRequest
{
    public ?string $email = null;
    public ?string $password = null;
    public ?string $passwordConfirm = null;
}
