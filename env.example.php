<?php

return [
    'app_name' => 'CSUCC Library Management System',
    'app_url' => 'http://localhost/csucc-library-management-system/public',
    'timezone' => 'Asia/Manila',
    'session_timeout_minutes' => 30,
    'db' => [
        'host' => '127.0.0.1',
        'port' => '3306',
        'database' => 'csucc_library',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ],
    'library' => [
        'max_books' => 5,
        'borrow_days' => 7,
        'penalty_per_day' => 5.00,
    ],
];
