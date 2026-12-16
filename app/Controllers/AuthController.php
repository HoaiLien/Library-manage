<?php

namespace Controllers;

use Core\BaseController;

class AuthController extends BaseController
{
    protected string $model = 'User';

    public function login(): void
    {
        view('auth/login');
    }

    public function logout(): void
    {
        session_unset();
        session_destroy();
        redirect('index');
    }
}
