<?php

function getDatabaseConfig(): array
{
    return [
        'database-pdo' => [
            'test' => [
                'url' => 'mysql:host=localhost:3306;dbname=talent_hub_test',
                'username' => 'root',
                'password' => ''
            ],
            'prod' => [
                'url' => 'mysql:host=localhost:3306;dbname=talent_hub',
                'username' => 'root',
                'password' => ''
            ],
            'docker' => [
                'url' => 'mysql:host=talent-hub-mysql;dbname=talent_hub',
                'username' => 'root',
                'password' => 'root'
            ]
        ],

        'database-mysqli' => [
            'test' => [
                'host' => 'localhost',
                'user' => 'root',
                'password' => '',
                'db_name' => 'talent_hub_test'
            ],
            'prod' => [
                'host' => 'localhost',
                'user' => 'root',
                'password' => '',
                'db_name' => 'talent_hub'
            ],
            'docker' => [
                'host' => 'talent-hub-mysql',
                'user' => 'root',
                'password' => 'root',
                'db_name' => 'talent_hub'
            ]
        ]
    ];
}
