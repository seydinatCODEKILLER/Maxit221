<?php
namespace App\Service;

use App\Core\Abstract\Singleton;
use App\Entity\Principal;
use App\Repository\CompteRepo;

class CompteService extends Singleton
{
    private CompteRepo $repo;

    public function __construct()
    {
        $this->repo = CompteRepo::getInstance();
    }

    public function getAllClientComptes(): array
    {
        return $this->repo->findAllComptesPrincipauxClients();
    }

     public function getCompteById(int $id): ?Principal
    {
        return $this->repo->findById($id);
    }
}
