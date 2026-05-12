<?php
define("APP_ACCESS", true);
require_once '../config/config.php';
require_once '../core/Autoloader.php';
require_once '../core/helpers.php';

// Enregistre l'autoloader
\Core\Autoloader::register();

// Démarre la session
Core\Session::start();
// Lance le router
new \Core\App();