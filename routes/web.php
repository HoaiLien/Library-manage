<?php

return [
    [
        'url' => '/',
        'name' => 'index',
        'controller' => \Controllers\BookController::class,
        'method' => 'index',
    ],
    [
        'url' => '/login',
        'name' => 'login',
        'controller' => \Controllers\AuthController::class,
        'method' => 'login',
    ],
    [
        'url' => '/register',
        'name' => 'register',
        'controller' => \Controllers\AuthController::class,
        'method' => 'register',
    ],
    [
        'url' => '/logout',
        'name' => 'logout',
        'controller' => \Controllers\AuthController::class,
        'method' => 'logout',
    ],
    [
        'url' => '/my-loans',
        'name' => 'loans',
        'controller' => \Controllers\BorrowController::class,
        'method' => 'myLoans',
    ],
    [
        'url' => '/history',
        'name' => 'history',
        'controller' => \Controllers\BorrowController::class,
        'method' => 'history',
    ],
    [
        'url' => '/borrow',
        'name' => 'borrow',
        'controller' => \Controllers\BorrowController::class,
        'method' => 'index',
    ],
    [
        'url' => '/admin/users',
        'name' => 'users',
        'controller' => \Controllers\UserController::class,
        'method' => 'index',
    ],
];