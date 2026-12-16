<?php

namespace Controllers;

use Core\BaseController;

class BorrowController extends BaseController
{
    protected string $model = 'Borrow';

    public function index(): void
    {
        view('borrow/index');
    }
}
