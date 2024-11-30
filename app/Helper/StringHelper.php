<?php

namespace ilhamrhmtkbr\App\Helper;

class StringHelper
{
    public static function toCapitalize($string)
    {
        $spacedString = preg_replace('/([a-z])([A-Z])/', '$1 $2', $string);
        return ucfirst($spacedString);
    }
}
