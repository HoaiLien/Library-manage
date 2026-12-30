<?php

namespace Controllers;

use Core\BaseController;

class BookController extends BaseController
{
    protected string $model = 'Book';

    public function index(): void
    {
        $this->requireLogin();    

        $books = [];

        if ($this->database) {
            $books = $this->database->getAll();
        }

        view('books/index', compact('books'));
    }
}
