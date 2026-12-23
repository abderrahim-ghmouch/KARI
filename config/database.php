<?php
return [
    'host' => getenv('DB_HOST') ?: 'localhost',
    'dbname' => getenv('DB_NAME') ?: 'KARI',
    'username' => getenv('DB_USER') ?: 'abdo',
    'password' => getenv('DB_PASS') !== false ? getenv('DB_PASS') : 'abdoabdo',
];