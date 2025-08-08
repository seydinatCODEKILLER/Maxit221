<?php

namespace App\Repository;

use App\Core\Abstract\AbstractRepository;
use App\Entity\Transaction;

class TransactionRepo extends AbstractRepository
{
    protected function __construct()
    {
        parent::__construct();
        $this->table = "transaction";
    }

      public function findLastByCompte(int $compteId, int $limit = 10): array
{
    // Note : on intègre directement $limit dans la requête (attention à bien valider la variable avant)
    $limit = (int) $limit; // forcer en entier pour sécurité

    $sql = "SELECT * FROM {$this->table} 
            WHERE compte_source = ? OR compte_destination = ?
            ORDER BY date_transaction DESC
            LIMIT $limit";  // ici, $limit est directement inséré

    return $this->query($sql, [$compteId, $compteId], function ($row) {
        return Transaction::toObject($row); 
    });
}
}
