<?php

namespace ilhamrhmtkbr\App\Domain\Candidate;

class Candidates
{
    public int $id;
    public ?string $name;
    public string $email;
    public ?string $phone;
    public int $job_id;
    public string $status;
}
