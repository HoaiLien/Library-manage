<?php

namespace Controllers;

use Core\BaseController;

class BorrowController extends BaseController
{
    protected string $model = 'Borrow';

    public function __construct()
    {
        $this->requireAdmin();
        parent::__construct();
    }

    public function index(): void
    {
        view('borrow/index');
    }
}
