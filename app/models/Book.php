<?php

namespace App\Models;

use \PDO;
use \Core\Model;

class Book extends Model
{
    protected string $table = 'books';

    //get all books with category and availability
    public function index(): array
    {
        $stmt = $this->db->query("SELECT b.title, b.author, b.created_at, c.name, b.book_id, b.status    
         FROM books b
         JOIN categories c  ON c.category_id = b.category_id ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    //get book by id with category and availability
    public function show(int $bookId): array| false
    {
        $stmt = $this->db->prepare("SELECT b.title, b.author, b.created_at, c.name, b.book_id, b.stock, b.description, b.isbn    
            FROM books b
            JOIN categories c  ON c.category_id = b.category_id WHERE b.book_id = ?");
        $stmt->execute([$bookId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    // get book by research
    public function search(string $query): array
    {
        $stmt = $this->db->prepare(
            "SELECT b.*, c.name as category_name
             FROM books b
             LEFT JOIN categories c ON b.category_id = c.category_id
             WHERE b.title LIKE ? OR b.author LIKE ?
             ORDER BY b.title ASC"
        );
        $stmt->execute(["%$query%", "%$query%"]);
        return $stmt->fetchAll();
    }


    // All available books only
    public function availableBookUser(): array
    {
        $stmt = $this->db->query("SELECT b.title, b.author, b.created_at, c.name, b.book_id, b.description, b.cover, b.isbn,
         b.stock    
         FROM books b
         JOIN categories c  ON c.category_id = b.category_id WHERE stock > 0 ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function availableBookAdmin(): array
    {
        $stmt = $this->db->query("SELECT b.title, b.author, b.created_at, c.name, b.book_id, b.status, b.isbn, b.description    
         FROM books b
         JOIN categories c  ON c.category_id = b.category_id WHERE b.status = 'disponible' ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // read by category
    public function byCategory(string $category): array
    {
        $stmt = $this->db->prepare("SELECT b.title, b.author, b.created_at, c.name, b.book_id, b.status, b.description    
         FROM books b
         JOIN categories c  ON c.category_id = b.category_id WHERE c.name = ? ORDER BY created_at DESC");
        $stmt->bindParam(1, $category, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // Dans Book.php —
    public function getCategories(): array
    {
        $stmt = $this->db->query("SELECT c.category_id, c.name, COUNT(b.book_id) as book_count FROM categories c LEFT JOIN books b ON c.category_id = b.category_id GROUP BY c.name, c.category_id ORDER BY name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
