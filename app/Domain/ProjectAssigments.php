<?php

namespace ilhamrhmtkbr\App\Domain\HR;

class ProjectAssigments
{
    public int $id;
    public int $project_id;
    public int $employee_id;
    public string $assigned_date;
}
