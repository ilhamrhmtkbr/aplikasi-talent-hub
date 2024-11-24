<?php

function getDatabaseConfig(): array
{
    return [
        'database' => [
            'test' => [
                'url' => 'mysql:host=localhost:3306;dbname=talent_hub_test',
                'username' => 'root',
                'password' => ''
            ],
            'prod' => [
                'url' => 'mysql:host=localhost:3306;dbname=talent_hub',
                'username' => 'root',
                'password' => ''
            ]
        ]
    ];
}
