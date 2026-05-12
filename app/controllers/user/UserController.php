<?php

namespace App\Controllers\User;

use Core\Controller;
use Core\Session;
use App\Models\User;

class UserController extends Controller
{

    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    // ── PROFIL ───────────────────────────────────
    // GET /user/profile
    public function profile(): void
    {
        $this->requireAuth();

        $userId  = Session::get('user_id');
        $user    = $this->userModel->show($userId);
        if (!$user) {
            Session::flash('error', 'Utilisateur introuvable.');
            $this->redirect('auth/login');
            return;
        }
        $borrows = $this->userModel->emprunts($userId);

        $this->views('user/profile', [
            'user'    => $user,
            'borrows' => $borrows,
            'title'   => 'Mon profil',
        ]);
    }

    // ── EDIT PROFIL ──────────────────────────────
    // GET /user/edit
    public function edit(): void
    {
        $this->requireAuth();

        $user = $this->userModel->show(Session::get('user_id'));

        $this->views('user/edit', [
            'user'  => $user,
            'title' => 'Modifier mon profil',
        ]);
    }

    // ── UPDATE PROFIL ────────────────────────────
    // POST /user/update
    public function update(): void
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('user/profile');
            return;
        }

        $userId = Session::get('user_id');
        $name   = trim($_POST['name']  ?? '');
        $email  = trim($_POST['email'] ?? '');

        if (empty($name) || empty($email)) {
            Session::flash('error', 'Nom et email obligatoires.');
            $this->redirect('user/edit');
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::flash('error', 'Email invalide.');
            $this->redirect('user/edit');
            return;
        }

        $data = [
            'name'  => htmlspecialchars($name),
            'email' => $email,
        ];

        // Mise à jour du mot de passe si renseigné
        $password = trim($_POST['password'] ?? '');
        $confirm  = trim($_POST['confirm']  ?? '');

        if (!empty($password)) {
            if (strlen($password) < 8) {
                Session::flash('error', 'Mot de passe trop court (8 caractères minimum).');
                $this->redirect('user/edit');
                return;
            }
            if ($password !== $confirm) {
                Session::flash('error', 'Les mots de passe ne correspondent pas.');
                $this->redirect('user/edit');
                return;
            }
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->userModel->update($userId, $data);

        // Met à jour le nom en session
        Session::set('user_name', htmlspecialchars($name));

        Session::flash('success', 'Profil mis à jour.');
        $this->redirect('user/profile');
    }
}
?>