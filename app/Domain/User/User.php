<?php

namespace ilhamrhmtkbr\App\Domain\User;

class User
{
    public int $id;
    public ?string $name;
    public string $email;
    public string $password;
    public ?string $image;
    public ?string $phone;
    public ?string $position;
    public ?int $department_id;
    public ?int $role_id;
    public ?string $hire_date;
    public string $status;
    public string $created_at;
    public string $updated_at;
}
