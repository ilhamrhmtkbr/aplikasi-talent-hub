<?php

namespace ilhamrhmtkbr\App\Domain;

class EmployeeShifts
{
    public ?int $id;
    public ?string $employee_id;
    public string $shift_start_time;
    public string $shift_end_time;
    public string $created_at;
}
