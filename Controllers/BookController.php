<?php
require_once __DIR__ . '/../Config.php';
require_once __DIR__ . '/../Models/Book.php';

class BookController
{
    
    public function addBook(Book $book)
    {
        $sql = "INSERT INTO book (title, author, publication_date, language, status, number_of_copies, category_id) 
                VALUES (:title, :author, :pub_date, :lang, :status, :copies, :cat_id)";
        $db = Config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                'title'    => $book->getTitle(),
                'author'   => $book->getAuthor(),
                'pub_date' => $book->getPublicationDate(),
                'lang'     => $book->getLanguage(),
                'status'   => $book->getStatus(),
                'copies'   => $book->getNumberOfCopies(),
                'cat_id'   => $book->getCategoryId()
            ]);
        } catch (Exception $e) { echo 'Error: ' . $e->getMessage(); }
    }

    
    public function listBooks()
    {
        $sql = "SELECT b.*, c.title AS category_name 
                FROM book b 
                LEFT JOIN category c ON b.category_id = c.id";
        $db = Config::getConnexion();
        try {
            return $db->query($sql)->fetchAll();
        } catch (Exception $e) { return []; }
    }

    
    public function getBookById($id)
    {
        $sql = "SELECT b.*, c.title AS category_name 
                FROM book b 
                LEFT JOIN category c ON b.category_id = c.id 
                WHERE b.id = :id";
        $db = Config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute(['id' => $id]);
            return $query->fetch();
        } catch (Exception $e) {
            return false;
        }
    }

    
    public function deleteBook($id)
    {
        $sql = "DELETE FROM book WHERE id = :id";
        $db = Config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute(['id' => $id]);
        } catch (Exception $e) { echo 'Error: ' . $e->getMessage(); }
    }

    
    public function updateBook(Book $book, $id)
    {
        $sql = "UPDATE book SET 
                title = :title, author = :author, publication_date = :pub_date, 
                language = :lang, status = :status, number_of_copies = :copies, 
                category_id = :cat_id 
                WHERE id = :id";
        $db = Config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                'title'    => $book->getTitle(),
                'author'   => $book->getAuthor(),
                'pub_date' => $book->getPublicationDate(),
                'lang'     => $book->getLanguage(),
                'status'   => $book->getStatus(),
                'copies'   => $book->getNumberOfCopies(),
                'cat_id'   => $book->getCategoryId(),
                'id'       => $id
            ]);
        } catch (Exception $e) { echo 'Error: ' . $e->getMessage(); }
    }
}