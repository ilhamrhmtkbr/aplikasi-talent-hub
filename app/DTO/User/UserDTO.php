<?php

namespace ilhamrhmtkbr\App\DTO\User\UserDTO {

    use ilhamrhmtkbr\App\Domain\User\User;

    class UserRegisterRequest
    {
        public ?string $email = null;
        public ?string $password = null;
        public ?string $passwordConfirm = null;
    }

    class UserRegisterResponse
    {
        public User $user;
    }
}
