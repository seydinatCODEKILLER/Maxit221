<?php

namespace App\Controller;

use App\Core\Validator;
use App\Service\AuthService;
use App\Core\Session;

class SecurityController
{
    private AuthService $authService;
    private Validator $validator;
    private Session $session;

    public function __construct()
    {
        $this->authService = AuthService::getInstance();
        $this->validator = Validator::getInstance();
        $this->session = Session::getInstance();
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleLogin();
            return;
        }

        $errors = $this->session->getFlash('errors');
        $old = $this->session->getFlash('old');

        render_view('security/login', 'security', [
            'errors' => $errors,
            'old' => $old
        ]);
    }

    private function handleLogin(): void
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $this->validator->validate([
            'email' => $email,
            'password' => $password
        ], [
            'email' => ['required', 'email'],
            'password' => ['required', 'min:6']
        ]);

        if ($this->validator->passes()) {
            $user = $this->authService->login($email, $password);

            if ($user) {
                // dd($user);
                redirect("/compte");
                exit;
            }

            $this->validator->addError('auth', 'Identifiants incorrects');
        }

        $this->session->setFlash('errors', $this->validator->errors());
        $this->session->setFlash('old', ['email' => $email]);


        redirect("/login");
    }

    public function logout(): void
    {
        $this->authService->logout();
        redirect("/login");
    }
}