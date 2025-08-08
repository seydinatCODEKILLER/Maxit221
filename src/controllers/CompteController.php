<?php
namespace App\Controller;

use App\Service\CompteService;
use App\Service\TransactionService;

class CompteController
{
    private CompteService $service;
    private TransactionService $transactionService;

    public function __construct()
    {
        $this->service = CompteService::getInstance();
         $this->transactionService = TransactionService::getInstance();
    }

    public function index(): void
    {
        $comptes = $this->service->getAllClientComptes();
        render_view('compte/index', 'base', ['comptes' => $comptes]);
    }

     public function details(int $id): void
    {
        $compte = $this->service->getCompteById($id);
        $transactions = $this->transactionService->getLastTransactionsByCompte($id, 10);
        // dd($transactions);

        render_view('compte/details', 'base', [
            'compte' => $compte,
            'transactions' => $transactions
        ]);
    }
}
