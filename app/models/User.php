<?php

namespace App\Models;

use \PDO;
use \Core\Model;

class User extends Model
{
    protected string $table = 'users';


    //get all users with emprunt count
    public function userWithCount(): array
    {
        $stmt = $this->db->query("SELECT u.*, COUNT(b.borrow_id) AS emprunt_count FROM users u LEFT JOIN borrows b ON u.user_id = b.user_id GROUP BY u.user_id");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
   

    // get user by email
    public function findByEmail(string $email): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE email = ?");
        $stmt->execute(["$email"]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    //get hashing password
    public function register(array $data)
    {
        $data['psd'] = password_hash($data['psd'], PASSWORD_DEFAULT);
        return $this->create($data);
    }

    // verify password
    public function verifyPassword(string $email, string $password): bool
    {
        $user = $this->findByEmail($email);
        if ($user) {
            return password_verify($password, $user['psd']);
        }
        return false;
    }

    //all emprunt of user
    public function emprunts (int $userid): array
    {
        $stmt = $this->db->prepare("SELECT bo.borrow_id, bo.borrowed_at, bo.returned_at, bo.due_date, b.title, b.author,
            CASE
                WHEN bo.returned_at IS NULL AND bo.due_date > NOW() THEN 'en cours'
                WHEN bo.returned_at IS NULL AND bo.due_date < NOW() THEN 'en retard'
                ELSE 'retourné'
            END AS status
            FROM borrows bo JOIN books b ON bo.book_id = b.book_id JOIN users u ON u.user_id = bo.user_id WHERE u.user_id = ? ORDER BY bo.borrowed_at DESC");
        $stmt->execute([$userid]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Override show() to use user_id instead of id
    public function show(int $userId): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Override update() to use user_id instead of id
    public function update(int $userId, array $data): bool
    {
        $fields = implode(' = ?, ', array_keys($data)) . ' = ?';
        $stmt = $this->db->prepare("UPDATE {$this->table} SET $fields WHERE user_id = ?");
        $values = array_values($data);
        $values[] = $userId;
        return $stmt->execute($values);
    }

    // Override delete() to use user_id instead of id
    public function delete(int $userId): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE user_id = ?");
        return $stmt->execute([$userId]);
    }

}
