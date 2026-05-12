<?php

namespace Core;

abstract class Controller
{
    //views display
    protected function views(string $view, array $data = []): void
    {
        extract($data);
        $viewPath = VIEWS_PATH . $view . '.php';
        if (!file_exists($viewPath)) {
            die(" Vue introuvable : $viewPath");
        }

        if ($view === 'auth/login' || $view === 'auth/register') {
            require_once $viewPath;
        } else {
            require_once VIEWS_PATH . 'layouts/header.php';
            require_once $viewPath;
            require_once VIEWS_PATH . 'layouts/footer.php';
        }
    }


    //redirection function avec urlencode sur les paramètres query string
    protected function redirect(string $url, array $params = []): void
    {
        if (!empty($params)) {
            $query = http_build_query($params); // ← encode automatiquement
            $url  .= '?' . $query;
        }
        header('Location: ' . BASE_URL . $url);
        exit;
    }


    // 
    protected function requireAuth(): void
    {
        if (!Session::get('user_id')) {
            $this->redirect('auth/login');
        }
    }

    protected function requireAdmin(): void
    {
        $this->requireAuth();
        if (Session::get('user_role') !== 'admin') {
            $this->redirect('');
        }
    }
}
