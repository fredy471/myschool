<?php

namespace Core;

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once dirname(__DIR__) . '/config/config.php';

class App
{
    private object|string $controller = 'AuthController';
    private string $method            = 'index';
    private array  $params            = [];

    public function __construct()
    {
        $url = $this->parseUrl();

        // ── Controller ──────────────────────────
        if (!empty($url[0])) {
            $segment        = strtolower($url[0]);
            $controllerName = ucfirst($segment) . 'Controller';

            // Cherche d'abord dans les sous-dossiers
            $subFolders = ['admin', 'user'];
            $found      = false;

            foreach ($subFolders as $folder) {
                if ($segment === $folder) {
                    $controllerClass = '\\App\\Controllers\\' . ucfirst($folder) . '\\' . $controllerName;
                    if (class_exists($controllerClass)) {
                        $this->controller = new $controllerClass();
                        $found = true;
                        break;
                    }
                }
            }

            // Si pas trouvé dans les sous-dossiers → cherche à la racine
            if (!$found) {
                $controllerClass = '\\App\\Controllers\\' . $controllerName;
                if (class_exists($controllerClass)) {
                    $this->controller = new $controllerClass();
                } else {
                    $this->notFound();
                    return;
                }
            }

            unset($url[0]);
        } else {
            // Controller par défaut
            $defaultClass     = '\\App\\Controllers\\AuthController';
            $this->controller = new $defaultClass();
        }

        // ── Méthode ─────────────────────────────
        if (!empty($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
            } else {
                $this->notFound();
                return;
            }
            unset($url[1]);
        } else {
            // Méthode par défaut
            $this->method = 'index';
        }

        // ── Paramètres ──────────────────────────
        $this->params = !empty($url) ? array_values($url) : [];

        // ── Appel ───────────────────────────────
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    private function parseUrl(): array
    {
        if (isset($_GET['url'])) {
            return explode('/', filter_var(
                rtrim($_GET['url'], '/'),
                FILTER_SANITIZE_URL
            ));
        }
        return [];
    }

    private function notFound(): void
    {
        http_response_code(404);
        if (file_exists(VIEWS_PATH . '404.php')) {
            require_once VIEWS_PATH . '404.php';
        } else {
            echo '<h1>404 — Page introuvable</h1>';
        }
    }
}
