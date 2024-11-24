<?php

namespace Nama\NameSpace\Nya\Apa;

use PHPUnit\Framework\TestCase;

class ReGexTest extends TestCase
{
    public function testReGex()
    {
        $path = "/products/12345/categories/abcde";
        $pattern = "#^/products/([0-9a-zA-Z]*)/categories/([0-9a-zA-Z]*)$#";
        // tanda ^ artinya awal, dan $ artinya akhir
        $result = preg_match($pattern, $path, $variables);

        self::assertEquals(1, $result);

        // var_dump($variables);

        // array_shift($variables);
        // var_dump($variables);
    }
}
