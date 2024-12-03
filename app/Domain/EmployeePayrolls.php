<?php

namespace ilhamrhmtkbr\App\Domain;

class EmployeePayrolls
{
    public ?int $id;
    public ?int $employee_id;
    public float $salary;
    public float $bonus;
    public float $deductions;
    public string $payment_date;
    public string $created_at;
}
