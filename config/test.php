<?php

function getTestConfig(string $item): string
{
    $config = [
        'domain' => 'service-nginx',
        'base_uri' => 'http://service-nginx' //karena di docker
    ];

    return $config[$item];
}
