<?php

namespace ilhamrhmtkbr\App\Helper;

class RoleHelper
{
    public static function getRoleName(?int $roleId): string
    {
        $roleName = 'Candidate';
        if ($roleId != null) {
            if ($roleId == 5) {
                $roleName = 'HR';
            } else {
                $roleName = 'Employee';
            }
        }

        return $roleName;
    }
}
