<?php

namespace ilhamrhmtkbr\App\Domain;

class EmployeeTimesheets
{
    public ?int $id;
    public ?string $employee_id;
    public string $work_date;
    public string $hours_worked;
    public string $created_at;
}
