<?php

/**
 * Retourne la classe "active" si la page courante correspond à la route donnée
 * 
 * Utilisation:
 * <a class="nav-link <?= isActive('book') ?>">Catalogue</a>
 * <a class="nav-link <?= isActive('borrow/index') ?>">Mes emprunts</a>
 * <a class="nav-link <?= isActive('admin') ?>">Admin</a>
 */
function isActive(string $route): string
{
    // Récupère la URL courante
    $currentUrl = $_GET['url'] ?? '';
    
    // Normalise (enlève le slash à la fin)
    $currentUrl = rtrim($currentUrl, '/');
    $route = rtrim($route, '/');
    
    // Vérifie si la route courante commence par la route donnée
    if ($currentUrl === $route || strpos($currentUrl, $route . '/') === 0) {
        return 'active';
    }
    
    return '';
}

/**
 * Alternative: retourne un tableau d'attributs pour une utilisation flexible
 */
function getActiveClass(string $route, string $class = 'active'): string
{
    return isActive($route) ? $class : '';
}
