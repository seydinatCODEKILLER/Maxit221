<?php

use App\Core\Middleware\Auth;
use App\Core\Router;

Router::addMiddleware('auth', Auth::class);