<?php

namespace App\Controllers;

use Core\Controller;

class TestController extends Controller
{
    public function index(): void
    {
        echo '<h1>Le routing fonctionne !</h1>';
        echo '<p> Enfoiré ! ça marche . yyn !!! </p>';
        echo '<p>Chef ton code marche</p>';
    }
}
