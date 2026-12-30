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

    public function register(): void
    {
        view('auth/register');
    }

    public function logout(): void
    {
        session_unset();
        session_destroy();
        redirect('login');
    }
}