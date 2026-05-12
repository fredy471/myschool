<?php

namespace App\Models;

use \Core\Model;
use \PDO;

class Borrow extends Model
{
    protected string $table = "borrows";

    //get all emprunt of all of user : -->admin dashboard
    public function index(): array
    {
        $stmt = $this->db->query("SELECT bo.borrow_id, bo.borrowed_at, bo.returned_at, bo.due_date, b.title, b.book_id,
         c.name AS category_name, u.name AS user_name,
        CASE
            WHEN bo.returned_at IS NULL AND due_date > NOW() THEN 'EN cours'
            WHEN due_date < NOW() THEN 'En retard'
            ELSE 'Terminé'
        END AS status
         FROM borrows bo JOIN books b ON bo.book_id = b.book_id JOIN users u ON u.user_id = bo.user_id JOIN categories c ON b.category_id = c.category_id");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    //get all informations about an emprunt by id
    public function show(int $borrowId): array|false
    {
        $stmt = $this->db->prepare("SELECT bo.borrow_id, bo.borrowed_at, bo.returned_at, bo.due_date,b.author,b.isbn, b.title,b.description, u.name AS user_name, c.name AS category_name, 
        CASE
            WHEN bo.returned_at IS NULL AND due_date > NOW() THEN 'EN cours'
            WHEN due_date < NOW() THEN 'En retard'
            ELSE 'Terminé'
        END AS status
         FROM borrows bo JOIN books b ON bo.book_id = b.book_id JOIN users u ON u.user_id = bo.user_id WHERE bo.borrow_id = ?");
        $stmt->execute([$borrowId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    // get emprunt by user name
    public function findByName(string $name): array
    {
        $stmt = $this->db->prepare("SELECT bo.borrow_id, bo.borrowed_at, bo.returned_at, b.title, u.name,
            CASE
                WHEN bo.returned_at IS NULL AND due_date > NOW() THEN 'EN cours'
                WHEN due_date < NOW() THEN 'En retard'
                ELSE 'Terminé'
            END AS status
         FROM borrows bo JOIN books b ON bo.book_id = b.book_id JOIN users u ON u.user_id = bo.user_id WHERE (u.name LIKE ?)");
        $stmt->execute(["%$name%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // get emprunt by book title
    public function findByTitle(string $title): array
    {
        $stmt = $this->db->prepare("SELECT bo.borrow_id, bo.borrowed_at, bo.returned_at, b.title, u.firstname, u.lastname,
        CASE
            WHEN bo.returned_at IS NULL AND due_date > NOW() THEN 'EN cours'
            WHEN due_date < NOW() THEN 'En retard'
            ELSE 'Terminé'
        END AS status
        FROM borrows bo JOIN books b ON bo.book_id = b.book_id JOIN users u ON u.user_id = bo.user_id WHERE b.title LIKE ?");
        $stmt->execute(["%$title%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // get emprunt not returned: afficher les infos de chaque livre et leur date d'emprunt 
    public function getNotReturnedBooksUser(int $userId): array
    {
        $stmt = $this->db->query("SELECT bo.borrow_id, bo.borrowed_at, bo.returned_at, bo.due_date, b.title, b.isbn, c.name AS category_name,
            CASE
                WHEN due_date < NOW() THEN 'En retard'
                WHEN due_date > NOW() THEN 'EN cours'
                ELSE 'Terminé'
            END AS status
            FROM borrows bo JOIN books b ON bo.book_id = b.book_id JOIN users u ON u.user_id = bo.user_id JOIN categories c ON b.category_id = c.category_id WHERE bo.returned_at IS NULL AND u.user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getNotReturnedBooksAdmin(): array
    {
        $stmt = $this->db->query("SELECT bo.borrow_id, bo.due_date, bo.borrowed_at, b.title, u.name, b.description, b.author, c.name AS category_name, b.isbn
            FROM borrows bo JOIN books b ON bo.book_id = b.book_id JOIN categories c ON b.category_id = c.category_id JOIN users u ON u.user_id = bo.user_id WHERE bo.returned_at IS NULL OR bo.due_date < NOW()");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // get emprunt already returned: afficher les infos de chaque livre et leur date de retour 
    public function getReturnedBooksAdmin(): array
    {
        $stmt = $this->db->query("SELECT bo.borrow_id, bo.borrowed_at, bo.returned_at, bo.due_date, b.title, c.name AS category_name,
            CASE
                WHEN due_date < NOW() THEN 'En retard'
            END AS status
            FROM borrows bo JOIN books b ON bo.book_id = b.book_id JOIN users u ON u.user_id = bo.user_id JOIN categories c ON b.category_id = c.category_id WHERE bo.returned_at IS NOT NULL");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getReturnedBooksUser(int $userId): array
    {
        $stmt = $this->db->query("SELECT bo.borrow_id, bo.borrowed_at, b.title, b.author, c.name AS category_name
            FROM borrows bo JOIN books b ON bo.book_id = b.book_id JOIN categories c ON b.category_id = c.category_id WHERE bo.returned_at IS NOT NULL AND bo.user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }



    // return a borrowed book : insertion de la date de retour et augmentation du stock du livre
    public function returnBook(int $borrowId): bool
    {
        $stmt =  $this->db->prepare("UPDATE borrows 
            SET returned_at = NOW() WHERE borrow_id = ? AND returned_at IS NULL");
        $stmt->execute([$borrowId]);

        if ($stmt->rowCount() > 0) {
            $stmt = $this->db->prepare("UPDATE books b JOIN borrows bo ON b.book_id = bo.book_id 
            SET 
            b.stock = b.stock + 1,
            b.status = 'disponible' 
            WHERE bo.borrow_id = ?");
            return $stmt->execute([$borrowId]);
        }
        return false;
    }

    //faire un emprunt : insertion de la date d'emprunt et diminution du stock du livre
    public function borrowBook(int $bookId, int $userId): bool
    {
        $stmt = $this->db->prepare("INSERT INTO borrows (book_id, user_id, borrowed_at, due_date) VALUES (?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 14 DAY))");
        $result = $stmt->execute([$bookId, $userId]);
        if ($result) {
            $stmt = $this->db->prepare("UPDATE books SET stock = stock - 1, status = CASE WHEN stock - 1 > 0 THEN 'disponible' ELSE 'indisponible' END 
            WHERE book_id = ?");
            return $stmt->execute([$bookId]);
        }
        return false;
    }

    // get emprunt of a user by userId : --> user dashboard
    public function myEmprunt(int $userId): array
    {
        $stmt = $this->db->prepare("SELECT bo.borrow_id, bo.borrowed_at, bo.returned_at, bo.due_date, b.title, b.author,
         CASE
                WHEN bo.returned_at IS NULL AND bo.due_date > NOW() THEN 'en cours'
                WHEN bo.returned_at IS NULL AND bo.due_date < NOW() THEN 'en retard'
                ELSE 'retourné'
            END AS status
         FROM borrows bo JOIN books b ON bo.book_id = b.book_id WHERE bo.user_id = ? ORDER BY bo.borrowed_at DESC");
        $stmt->execute([$userId]);
        return  $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function CurrentBorrow(int $userId): array
    {
        $stmt = $this->db->prepare("SELECT bo.borrow_id, bo.borrowed_at, bo.returned_at, bo.due_date, b.title, u.name,
         CASE
                WHEN bo.returned_at IS NULL AND bo.due_date > NOW() THEN 'en cours'
                WHEN bo.due_date < NOW() THEN 'en retard'
                ELSE 'retourné'
            END AS status
         FROM borrows bo JOIN books b ON bo.book_id = b.book_id JOIN users u ON u.user_id = bo.user_id WHERE bo.user_id = ? AND bo.returned_at IS NULL ORDER BY bo.borrowed_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function recent(): array
    {
        $stmt = $this->db->query("SELECT bo.borrow_id, bo.borrowed_at, bo.returned_at, b.title, u.name
         FROM borrows bo JOIN books b ON bo.book_id = b.book_id JOIN users u ON u.user_id = bo.user_id  ORDER BY borrowed_at DESC LIMIT 5");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function stepForReturn(int $userId, int $bookId): bool
    {
        $stmt = $this->db->prepare("SELECT * FROM borrows WHERE user_id = ? AND book_id = ? AND returned_at IS NULL");
        $stmt->execute([$userId, $bookId]);
        return (bool) $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function stepForBorrowing(int $bookId): bool
    {
        $userId = \Core\Session::get('user_id');
        $stmt = $this->db->prepare("SELECT * FROM borrows WHERE user_id = ? AND book_id = ? AND returned_at IS NULL");
        $stmt->execute([$userId, $bookId]);
        return (bool) $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
