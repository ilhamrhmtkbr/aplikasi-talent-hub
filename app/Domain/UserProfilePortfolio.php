<?php

namespace ilhamrhmtkbr\App\Domain;

class UserProfilePortfolio
{
    public ?int $id;
    public ?string $user_id;
    public string $title;
    public string $description;
    public string $link;
    public string $picture;
    public string $created_at;
}
