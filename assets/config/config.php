<?php

use Hanafalah\ModuleProcurement\Commands;

return [
    'namespace' => 'Hanafalah\\ModuleMedicalProcurement',
    'app' => [
        'contracts' => [
            //ADD YOUR CONTRACTS HERE
        ]
    ],
    'libs' => [
        'model' => 'Models',
        'contract' => 'Contracts',
        'schema' => 'Schemas',
        'database' => 'Database',
        'data' => 'Data',
        'resource' => 'Resources',
        'migration' => '../assets/database/migrations'
    ],
    'libs' => [
        'model' => 'Models',
        'contract' => 'Contracts'
    ],
    'database' => [
        'models' => [
        ]
        ],
    'commands' => [
        Commands\InstallMakeCommand::class
    ],
];
