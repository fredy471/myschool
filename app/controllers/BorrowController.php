<?php

namespace App\Controllers;

use Core\Controller;
use Core\Session;
use App\Models\Borrow;
use App\Models\Book;

class BorrowController extends Controller
{

    private Borrow $borrowModel;
    private Book   $bookModel;

    public function __construct()
    {
        $this->borrowModel = new Borrow();
        $this->bookModel   = new Book();
    }

    // ── EMPRUNTER ────────────────────────────────
    // POST /borrow/create/1
    public function create(int $bookId): void
    {
        $this->requireAuth();

        // 1. Vérifie que le livre existe et est disponible
        $book = $this->bookModel->show($bookId);
        if (!$book || $book['stock'] <= 0) {
            Session::flash('error', 'Ce livre n\'est pas disponible.');
            $this->redirect('book');
            return;
        }

        $userId = Session::get('user_id');

        // 2. Vérifie que l'user n'a pas déjà emprunté ce livre
        if ($this->borrowModel->stepForBorrowing($bookId)) {
            Session::flash('error', 'Ce livre est déjà emprunté.');
            $this->redirect('book/show/' . $bookId);
            return;
        }

        // 3. Crée l'emprunt et decrementer le stock du livre
        $this->borrowModel->borrowBook($bookId, $userId);
     
        Session::flash('success', 'Livre emprunté avec succès. À retourner avant le ' .
            date('d/m/Y', strtotime('+14 days')) . '.');
        $this->redirect('user/profile');
    }

    // ── RETOURNER ────────────────────────────────
    // POST /borrow/return/1
    public function return(int $borrowId): void
    {
        $this->requireAuth();

        // 1. Vérifie que l'emprunt existe
        $borrow = $this->borrowModel->show($borrowId);
        if (!$borrow) {
            Session::flash('error', 'Emprunt introuvable.');
            $this->redirect('user/profile');
            return;
        }

        // 2. Vérifie que l'emprunt appartient à l'user connecté
        if (
            $borrow['user_id'] !== Session::get('user_id') &&
            Session::get('user_role') !== 'admin'
        ) {
            Session::flash('error', 'Action non autorisée.');
            $this->redirect('user/profile');
            return;
        }

         $userId = Session::get('user_id');
         $bookId = $borrow['book_id'];

        // 3. Verifier si le livre n'est pas deja retourné et je retourne
        $book = $this->borrowModel->stepForReturn($userId, $bookId);
        if ($book) {
            $this->borrowModel->returnBook($borrowId);
        }

        Session::flash('success', 'Livre retourné avec succès.');
        $this->redirect('user/profile');
    }

    // ── MES EMPRUNTS ─────────────────────────────
    // GET /borrow/index
    public function index(): void
    {
        $this->requireAuth();

        $userId  = Session::get('user_id');
        $borrows = $this->borrowModel->myEmprunt($userId);

        $this->views('borrows/index', [
            'borrows' => $borrows,
            'title'   => 'Mes emprunts',
        ]);
    }
}


?>
