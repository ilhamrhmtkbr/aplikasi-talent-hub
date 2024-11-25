<?php

namespace ilhamrhmtkbr\App\Exception;

class ValidationException extends \Exception
{
    private $validationErrors;

    public function __construct(array $validationErrors)
    {
        $this->validationErrors = $validationErrors;
    }

    public function getErrors()
    {
        return $this->validationErrors;
    }
}
