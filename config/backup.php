<?php

return [
    'mysqldump_path' => env('MYSQLDUMP_PATH', 'mysqldump'),
    'path' => env('BACKUP_PATH', storage_path('app/backups')),
];
