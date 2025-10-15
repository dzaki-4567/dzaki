<?php

require_once "Controllers.php";
require_once "models/Category.php";
require_once "models/Book.php";

class BookController extends Controllers
{
    static function index()
    {
        $dataLogin = $_SESSION["is_login"] ?? false;
        $book = new Book();
        $category = new Category();
        $data = [
            'books' => $book->getData(),
            'categories' => $category->getData()
        ];
        return self::view("views/book.php", $data, $dataLogin);
    }

    static function create()
    {
        // session_start();
        if (!isset($_SESSION["is_login"])) {
            return header("Location: http://localhost:8000/auth");
        }

        $data = new Category();
        return self::view("views/admin/create_book.php", $data->getData());
    }

    static function store()
    {
        
        if (!isset($_SESSION["is_login"])) {
            return header("Location: http://localhost:8000/auth");
        }

        // Validation
        if (
            empty($_REQUEST["title"]) ||
            empty($_REQUEST["author"]) ||
            empty($_REQUEST["year"]) ||
            empty($_REQUEST["qty"]) ||
            empty($_REQUEST["category_id"])
        ) {
            $_SESSION['ERROR'] = "All fields must be filled!";
            return header("Location: http://localhost:8000/create-book");
        }

        try {
            $book = new Book();
            $data = [
                'title' => $_REQUEST["title"],
                'author' => $_REQUEST["author"],
                'year' => $_REQUEST["year"],
                'qty' => $_REQUEST["qty"],
                'category_id' => $_REQUEST["category_id"]
            ];

            $book->store($data);
            $_SESSION['success'] = "Book created successfully!";
            return header("Location: http://localhost:8000/book");
        } catch (Exception $e) {
            $_SESSION['ERROR'] = "Failed to create book: " . $e->getMessage();
            return header("Location: http://localhost:8000/create-book");
        }
    }

    static function show($id)
    {
        
        if (!isset($_SESSION["is_login"])) {
            return header("Location: http://localhost:8000/auth");
        }

        $book = new Book();
        $category = new Category();
        $data = [
            'book' => $book->getById($id),
            'categories' => $category->getData()
        ];
        
        if (!$data['book']) {
            $_SESSION['ERROR'] = "Book not found!";
            return header("Location: http://localhost:8000/book");
        }

        return self::view("views/admin/update_book.php", $data);
    }

    static function update($id)
    {
        
        if (!isset($_SESSION["is_login"])) {
            return header("Location: http://localhost:8000/auth");
        }

        // Validation
        if (
            empty($_REQUEST["title"]) ||
            empty($_REQUEST["author"]) ||
            empty($_REQUEST["year"]) ||
            empty($_REQUEST["qty"]) ||
            empty($_REQUEST["category_id"])
        ) {
            $_SESSION['ERROR'] = "All fields must be filled!";
            return header("Location: http://localhost:8000/book/$id/edit");
        }

        try {
            $book = new Book();
            $data = [
                'title' => $_REQUEST["title"],
                'author' => $_REQUEST["author"],
                'year' => $_REQUEST["year"],
                'qty' => $_REQUEST["qty"],
                'category_id' => $_REQUEST["category_id"]
            ];

            $book->update($id, $data);
            $_SESSION['success'] = "Book updated successfully!";
            return header("Location: http://localhost:8000/book");
        } catch (Exception $e) {
            $_SESSION['ERROR'] = "Failed to update book: " . $e->getMessage();
            return header("Location: http://localhost:8000/book/$id/edit");
        }
    }

    static function destroy($id)
    {
        
        if (!isset($_SESSION["is_login"])) {
            return header("Location: http://localhost:8000/auth");
        }

        try {
            $book = new Book();
            $book->destroy($id);
            $_SESSION['success'] = "Book deleted successfully!";
        } catch (Exception $e) {
            $_SESSION['ERROR'] = "Failed to delete book: " . $e->getMessage();
        }

        return header("Location: http://localhost:8000/book");
    }
}