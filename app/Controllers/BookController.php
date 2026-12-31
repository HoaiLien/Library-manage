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
            /** @var \Models\Book $bookModel */
            $bookModel = $this->database;
            $books = $bookModel->getAll();
        }

        view('books/index', compact('books'));
    }
    // feature / View book list
    public function manage ():void {
        $this->requireAdmin();

        /** @var \Models\Book $bookModel */
        $bookModel = $this->database;

        $q = $_GET['q'] ?? '';
        $keyword = is_string($q) ? trim($q): '' ;

        $perPage = 10;
        $total = $bookModel->countForAdmin ($keyword);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, (int) ($_GET['page'] ?? '')), $totalPages);

        $books = $bookModel->getPageForAdmin($keyword, $perPage, ($page - 1) * $perPage);

        view('admin/books' , compact('books', 'keyword', 'page', 'totalPages'));
    }
}
