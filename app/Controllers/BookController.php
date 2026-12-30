<?php

namespace Controllers;

use Core\BaseController;

class BookController extends BaseController
{
    protected string $model = 'Book';

    public function index(): void
    {
        // Sách mẫu: mã, tên, tác giả, thể loại, số lượng, kệ
        $samples = [
            ['B001', 'Algorithms & Programming', 'Lê Minh Hoàng', 'Information Technology', 4, 'A3-12'],
            ['B002', 'Macroeconomics', 'N. Gregory Mankiw', 'Economics', 0, 'B1-04'],
            ['B003', 'Operating System Concepts', 'Abraham Silberschatz', 'Information Technology', 5, 'A2-08'],
            ['B004', 'The Story of Civilization', 'Will Durant', 'General Science', 3, 'D1-11'],
        ];

        // Tìm tất cả ảnh trong public/assets/image
        $folder = dirname(__DIR__, 2) . '/public/assets/image/';
        $images = glob($folder . '*.{jpg,jpeg,png,webp,JPG,PNG}', GLOB_BRACE);

        $books = [];

        foreach ($samples as $i => [$code, $title, $author, $category, $quantity, $shelf]) {
            $books[] = [
                'book_code'      => $code,
                'title'          => $title,
                'author'         => $author,
                'category'       => $category,
                'quantity'       => $quantity,
                'shelf_location' => $shelf,
                'status'         => 'available',
                'image'          => isset($images[$i]) ? basename($images[$i]) : '',
            ];
        }

        view('home/index', compact('books'));
    }
}