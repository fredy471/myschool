<?php

namespace App\Controllers;

use Core\Controller;
use Core\Session;
use App\Models\Book;

class BookController extends Controller
{

    private Book $bookModel;

    public function __construct()
    {
        $this->bookModel = new Book();
    }

    // ── INDEX ────────────────────────────────────    
    // GET /book
    public function index(): void
    {
        $books      = $this->bookModel->availableBookUser();
        $categories = $this->bookModel->getCategories(); // ← depuis Book

        $this->views('books/index', [
            'books'      => $books,
            'categories' => $categories,
            'title'      => 'Catalogue — Bibliothèque', // title fait quoi ici
        ]);
    }

    // ── SHOW ─────────────────────────────────────
    // GET /book/show/1
    public function show(int $bookId): void
    {
        $book = $this->bookModel->show($bookId);

        if (!$book) {
            Session::flash('error', 'Livre introuvable.');
            $this->redirect('book');
            return;
        }

        $this->views('books/show', [
            'book'  => $book,
            'title' => $book['title'],
        ]);
    }

    // ── CREATE ───────────────────────────────────
    // GET /book/create
    public function create(): void
    {
        $this->requireAdmin();
        $categories = $this->bookModel->getCategories(); // ← depuis Book

        $this->views('books/create', [
            'categories' => $categories,
            'title'      => 'Ajouter un livre',
        ]);
    }

    // ── STORE ────────────────────────────────────
    // POST /book/store
    public function store(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('book');
            return;
        }

        $title  = trim($_POST['title']  ?? '');
        $author = trim($_POST['author'] ?? '');
        $isbn = trim($_POST['isbn'] ?? '');


         if (empty($title) || empty($author)) {
            Session::flash('error', 'Le titre et l\'auteur sont obligatoires.');
            $this->redirect('book/create');
            return;
        }

        if(!preg_match('/^[0-9\-]+$/', $isbn) || strlen($isbn) > 13) {
            Session::flash('error', 'Le ISBN ne peut compter plus de 13 chiffres.');
            $this->redirect('book/create');
            return;
        }


        $data = [
            'title'       => htmlspecialchars($title),
            'author'      => htmlspecialchars($author),
            'isbn'        => htmlspecialchars(trim($_POST['isbn']        ?? '')),
            'category_id' => (int) ($_POST['category_id'] ?? 0),
            'description' => htmlspecialchars(trim($_POST['description'] ?? '')),
        ];

        $this->bookModel->create($data);
        Session::flash('success', 'Livre ajouté avec succès.');
        $this->redirect('book');
    }

    // ── EDIT ─────────────────────────────────────
    // GET /book/edit/1
    public function edit(int $id): void
    {
        $this->requireAdmin();

        $book = $this->bookModel->show($id);
        if (!$book) {
            Session::flash('error', 'Livre introuvable.');
            $this->redirect('book');
            return;
        }

        $categories = $this->bookModel->getCategories(); // ← depuis Book

        $this->views('books/edit', [
            'book'       => $book,
            'categories' => $categories,
            'title'      => 'Modifier — ' . $book['title'],
        ]);
    }

    // ── UPDATE ───────────────────────────────────
    // POST /book/update/1
    public function update(int $bookId): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('book');
            return;
        }

        $book = $this->bookModel->show($bookId);
        if (!$book) {
            Session::flash('error', 'Livre introuvable.');
            $this->redirect('book');
            return;
        }

        $data = [
            'title'       => htmlspecialchars(trim($_POST['title']       ?? '')),
            'author'      => htmlspecialchars(trim($_POST['author']      ?? '')),
            'isbn'        => htmlspecialchars(trim($_POST['isbn']        ?? '')),
            'category_id' => (int) ($_POST['category_id'] ?? 0),
            'stock'       => (int) ($_POST['stock']       ?? 1),
            'description' => htmlspecialchars(trim($_POST['description'] ?? '')),
        ];

        $this->bookModel->update($bookId, $data);
        Session::flash('success', 'Livre modifié avec succès.');
        $this->redirect('book/show/' . $bookId);
    }

    // ── DELETE ───────────────────────────────────
    // POST /book/delete/1
    public function delete(int $bookId): void
    {
        $this->requireAdmin();

        $book = $this->bookModel->show($bookId);
        if (!$book) {
            Session::flash('error', 'Livre introuvable.');
            $this->redirect('book');
            return;
        }

        $this->bookModel->delete($bookId);
        Session::flash('success', 'Livre supprimé.');
        $this->redirect('book');
    }

    // ── SEARCH ───────────────────────────────────
    // GET /book/search?q=petit+prince
    public function search(): void
    {
        $query = trim($_GET['q'] ?? '');

        if (empty($query)) {
            $this->redirect('book');
            return;
        }

        $books = $this->bookModel->search($query);

        $this->views('books/index', [
            'books' => $books,
            'query' => htmlspecialchars($query),
            'title' => 'Résultats pour "' . htmlspecialchars($query) . '"',
        ]);
    }
}
