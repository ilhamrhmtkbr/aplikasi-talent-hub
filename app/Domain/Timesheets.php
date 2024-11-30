<?php

namespace ilhamrhmtkbr\App\Domain\Employee;

class Timesheets
{
    public int $id;
    public int $employee_id;
    public string $check_in_time;
    public string $check_out_time;
    public string $total_hours;
}
