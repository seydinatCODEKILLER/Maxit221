<?php

namespace App\Core\Middleware;

use App\Core\Session;

class Auth
{
    private Session $session;

    public function __construct()
    {
        $this->session = Session::getInstance();
    }

    public function handle(): void
    {
        if (!$this->session->get('user')) {
            header('Location: /login');
            exit;
        }
    }
}