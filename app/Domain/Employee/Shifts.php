<?php

namespace ilhamrhmtkbr\App\Domain\Employee;

class Shifts
{
    public int $id;
    public int $employee_id;
    public int $project_id;
    public string $shift_date;
    public string $shift_time_start;
    public string $shift_time_end;
}
