<?php
namespace App\Repository;

use App\Core\Abstract\AbstractRepository;
use App\Entity\Principal;

class CompteRepo extends AbstractRepository
{
    public function __construct()
    {
        parent::__construct();
        $this->table = "compte";
    }

    public function findAllComptesPrincipauxClients(): array
    {
        $sql = "SELECT c.*, p.nom, p.prenom, p.type_personne
                FROM {$this->table} c
                INNER JOIN personne p ON c.id_personne = p.id
                WHERE p.type_personne = 'client'
                  AND c.type_compte = 'principal'";

        return $this->query($sql, [], fn($row) => Principal::toObject($row));
    }

        public function findById(int $id): ?Principal
    {
        $sql = "SELECT c.*, p.nom, p.prenom, p.type_personne
                FROM {$this->table} c
                INNER JOIN personne p ON c.id_personne = p.id
                WHERE c.id = ? AND c.type_compte = 'principal' 
                LIMIT 1";

        $result = $this->query($sql, [$id], fn($row) => Principal::toObject($row), true);
        return $result;
    }
}
