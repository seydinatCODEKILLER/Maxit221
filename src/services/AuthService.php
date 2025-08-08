<?php

namespace App\Service;

use App\Core\Abstract\Singleton;
use App\Core\Session;
use App\Entity\ServiceCommerciale;
use App\Repository\AuthRepo;

class AuthService extends Singleton
{
    private AuthRepo $authRepo;
    private Session $session;

    public function __construct()
    {
        $this->authRepo = AuthRepo::getInstance();
        $this->session = Session::getInstance();
    }

    public function login(string $email, string $password): ?ServiceCommerciale
    {
        $user = $this->authRepo->verifyCredentials($email, $password);

        if ($user) {
            $this->session->set('user', $user->toArray());
            return $user;
        }

        return null;
    }

    public function logout(): void
    {
        $this->session->destroy();
    }

    public function getCurrentUser(): ?array
    {
        return $this->session->get('user');
    }

    public function isAuthenticated(): bool
    {
        return $this->session->get('user');
    }

    public function isVendeur(): bool
    {
        return $this->session->get('role') === 'Vendeur';
    }

    public function isClient(): bool
    {
        return $this->session->get('role') === 'Client';
    }
}