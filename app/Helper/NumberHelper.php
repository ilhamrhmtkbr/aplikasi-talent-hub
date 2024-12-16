<?php

namespace ilhamrhmtkbr\App\Helper;

class NumberHelper
{
    public static function convertNumberToRupiah(int $value): string
    {
        return "Rp " . number_format($value, 0, ',', '.');
    }
}
