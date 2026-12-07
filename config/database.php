<?php

declare(strict_types=1);

return [
    'host'     => getenv('ADUAN_DB_HOST') ?: '127.0.0.1',
    'port'     => getenv('ADUAN_DB_PORT') ?: '3306',
    'dbname'   => getenv('ADUAN_DB_NAME') ?: 'aduan_warga',
    'username' => getenv('ADUAN_DB_USER') ?: 'root',
    'password' => getenv('ADUAN_DB_PASS') !== false ? getenv('ADUAN_DB_PASS') : '',
    'charset'  => 'utf8mb4',
];
