<?php

namespace ilhamrhmtkbr\App\DTO\User;

class UserPasswordUpdateRequest
{
    public ?string $id = null;
    public ?string $oldPassword = null;
    public ?string $newPassword = null;
}
