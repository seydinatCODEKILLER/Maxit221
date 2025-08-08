<?php

use App\Controller\CompteController;
use App\Controller\SecurityController;
use App\Core\Router;


// Routes d'authentification
Router::add('login', SecurityController::class, 'login', 'ANY');
Router::add('logout', SecurityController::class, 'logout', 'GET', ['auth']);

// Routes publiques
Router::add('', SecurityController::class, 'login', 'GET');
Router::add('compte', CompteController::class, 'index', 'GET');

Router::add('compte/{id}', CompteController::class, 'details', 'GET', ['auth']);