<?php

namespace Controllers;

use Core\BaseController;

class UserController extends BaseController
{
    protected string $model = 'User';

    public function index(): void
    {
        view('admin/users');
    }
}

