<?php

namespace ilhamrhmtkbr\App\DTO\User\Register;

class UserRegisterRequest
{
    public ?string $email = null;
    public ?string $password = null;
    public ?string $passwordConfirm = null;
}
