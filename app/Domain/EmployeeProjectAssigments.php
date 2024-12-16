<?php

namespace ilhamrhmtkbr\App\Domain;

class EmployeeProjectAssigments
{
    public ?int $id;
    public ?string $employee_id;
    public int $project_id;
    public string $role_in_project;
    public string $assigned_date;
}
