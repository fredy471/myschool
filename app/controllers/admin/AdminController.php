<?php

namespace App\Controllers\Admin;

use Core\Controller;
use Core\Session;
use App\Models\Book;
use App\Models\User;
use App\Models\Borrow;

class AdminController extends Controller
{

    private Book   $bookModel;
    private User   $userModel;
    private Borrow $borrowModel;

    public function __construct()
    {
        $this->bookModel   = new Book();
        $this->userModel   = new User();
        $this->borrowModel = new Borrow();
    }

    // ── DASHBOARD ────────────────────────────────
    // GET /admin
    public function index(): void
    {
        $this->requireAdmin();

        $this->views('admin/dashboard', [
            'title'         => 'Dashboard Admin',
            'totalBooks'    => count($this->bookModel->index()),
            'totalUsers'    => count($this->userModel->index()),
            'totalBorrows'  => count($this->borrowModel->index()),
            'recentBorrows' => $this->borrowModel->recent(),
        ]);
    }

    // ── LISTE USERS ──────────────────────────────
    // GET /admin/users
    public function users(): void
    {
        $this->requireAdmin();

        $users = $this->userModel->index();
        $this->views('admin/users', [
            'users' => $users,
            'title' => 'Gestion des utilisateurs',
        ]);
    }

    // ── SUPPRIMER USER ───────────────────────────
    // POST /admin/deleteUser/1
    public function deleteUser(int $id): void
    {
        $this->requireAdmin();

        // Empêche l'admin de se supprimer lui-même
        if ($id === Session::get('user_id')) {
            Session::flash('error', 'Vous ne pouvez pas supprimer votre propre compte.');
            $this->redirect('admin/users');
            return;
        }

        $this->userModel->delete($id);
        Session::flash('success', 'Utilisateur supprimé.');
        $this->redirect('admin/users');
    }

    // ── TOUS LES EMPRUNTS ────────────────────────
    // GET /admin/borrows
    public function borrows(): void
    {
        $this->requireAdmin();

        $borrows = $this->borrowModel->index();
        $this->views('admin/borrows', [
            'borrows' => $borrows,
            'title'   => 'Tous les emprunts',
        ]);
    }
}
