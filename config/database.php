<?php

return [
    'host' => getenv('DB_HOST') ?: 'localhost',
    'port' => getenv('DB_PORT') ?: '3306',
    'db_name' => getenv('DB_DATABASE') ?: 'library_management',
    'user' => getenv('DB_USERNAME') ?: 'root',
    'pass' => getenv('DB_PASSWORD') ?: '',
    'subdirectory' => getenv('APP_SUBDIRECTORY') ?: '',
    'app_url' => getenv('APP_URL') ?: '',
    'public_url' => getenv('ASSET_URL') ?: '/public',
];
