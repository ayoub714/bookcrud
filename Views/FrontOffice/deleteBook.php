<?php
include '../../Controllers/BookController.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $bookController = new BookController();
    $bookController->deleteBook($_POST['id']);
}

header('Location: bookList.php');
exit;
?>