<?php

namespace ilhamrhmtkbr\App\Domain;

class EmployeeProjects
{
    public ?int $id;
    public ?string $user_id;
    public string $name;
    public string $description;
    public string $start_date;
    public string $end_date;
    public string $status;
    public string $created_at;
    public string $updated_at;
}
