<?php

return [
    'host' => getenv('DB_HOST') ?: '',
    'port' => (int) (getenv('DB_PORT') ?: 3306),
    'dbname' => getenv('DB_NAME') ?: '',
    'username' => getenv('DB_USER') ?: '',
    'password' => getenv('DB_PASSWORD'),
    'charset' => 'utf8mb4',
];
