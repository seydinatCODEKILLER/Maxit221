<?php

namespace App\Service;

use App\Repository\TransactionRepo;
use App\Core\Abstract\Singleton;

class TransactionService extends Singleton
{
    private TransactionRepo $repo;

    protected function __construct()
    {
        $this->repo = TransactionRepo::getInstance();
    }

    public function getLastTransactionsByCompte(int $idCompte, int $limit = 10): array
    {
        return $this->repo->findLastByCompte($idCompte, $limit);
    }
}
