<?php

namespace App\Controllers;

use Core\Controller;
use Core\Session;
use App\Models\User;

class AuthController extends Controller
{

    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }


    // index method to redirect to login if not authenticated or to book list if authenticated
    public function index(): void
    {
        if (Session::get('user_id')) {
            $this->redirect('book');
            return;
        }

        $this->login();
    }


    // ── LOGIN FORM ───────────────────────────────
    // GET /auth/login
    public function login(): void
    {
        $this->views('auth/login', ['title' => 'Connexion']);
    }


    // ── LOGIN PROCESS ────────────────────────────
    // POST /auth/login
    public function authenticate(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('auth/login');
            return;
        }

        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');

        // Validation basique
        if (empty($email) || empty($password)) {
            Session::flash('error', 'Email et mot de passe obligatoires.');
            $this->redirect('auth/login');
            return;
        }


        // Cherche le user
        $user = $this->userModel->findByEmail($email);

        // Vérifie le mot de passe
        if (!$user || !$this->userModel->verifyPassword($email, $password)) {
            Session::flash('error', 'Email ou mot de passe incorrect.');
            $this->redirect('auth/login');
            return;
        }

        // Crée la session
        Session::set('user_id',   $user["user_id"]);
        Session::set('user_name', $user["name"]);
        Session::set('user_role', $user["role"]);

        Session::flash('success', 'Bienvenue ' . $user["name"] . ' !');
        $this->redirect('book');
    }

    // ── REGISTER FORM ────────────────────────────
    // GET /auth/register
    public function register(): void
    {
        if (Session::get('user_id')) {
            $this->redirect('book');
            return;
        }
        $this->views('auth/register', ['title' => 'Inscription']);
    }

    // ── REGISTER PROCESS ─────────────────────────
    // POST /auth/register
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('auth/register');
            return;
        }

        $name     = trim($_POST['name']     ?? '');
        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');
        $confirm  = trim($_POST['confirm']  ?? '');

        // Validations
        if (empty($name) || empty($email) || empty($password)) {
            Session::flash('error', 'Tous les champs sont obligatoires.');
            $this->redirect('auth/register');
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::flash('error', 'Email invalide.');
            $this->redirect('auth/register');
            return;
        }

        if (strlen($password) < 8) {
            Session::flash('error', 'Le mot de passe doit contenir au moins 8 caractères.');
            $this->redirect('auth/register');
            return;
        }

        if ($password !== $confirm) {
            Session::flash('error', 'Les mots de passe ne correspondent pas.');
            $this->redirect('auth/register');
            return;
        }

        // Vérifie si l'email existe déjà
        if ($this->userModel->findByEmail($email)) {
            Session::flash('error', 'Cet email est déjà utilisé.');
            $this->redirect('auth/register');
            return;
        }

        // Crée le user
        $this->userModel->register([
            'name'     => htmlspecialchars($name),
            'email'    => $email,
            'psd' => $password,
            'role'     => 'user',
        ]);
        $this->redirect('index');
    }

    // ── LOGOUT ───────────────────────────────────
    // GET /auth/logout
    public function logout(): void
    {
        Session::destroy();
        $this->redirect('auth/login');
    }
}
