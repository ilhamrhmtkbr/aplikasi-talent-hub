<?php

namespace ilhamrhmtkbr\App\Domain\HR;

class Payrolls
{
    public int $id;
    public int $employee_id;
    public float $salary;
    public float $bonus;
    public float $deductions;
    public string $payroll_date;
}
