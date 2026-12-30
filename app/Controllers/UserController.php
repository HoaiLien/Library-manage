<?php

namespace Controllers;

use Core\BaseController;

class UserController extends BaseController
{
    protected string $model = 'User';

    public function __construct()
    {
        $this->requireAdmin();
        parent::__construct();
    }

    public function index(): void
    {
        view('admin/users');
    }
}

