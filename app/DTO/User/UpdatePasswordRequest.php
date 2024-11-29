<?php

namespace ilhamrhmtkbr\App\DTO\User;

class UpdatePasswordRequest
{
    public ?string $id = null;
    public ?string $oldPassword = null;
    public ?string $newPassword = null;
}
