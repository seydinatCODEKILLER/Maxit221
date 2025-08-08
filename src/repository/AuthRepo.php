<?php

namespace App\Repository;

use App\Core\Abstract\AbstractRepository;
use App\Entity\ServiceCommerciale;

class AuthRepo extends AbstractRepository
{

    public function __construct()
    {
        parent::__construct();
        $this->table = "personne";
    }

    public function findByEmail(string $email): ?ServiceCommerciale
    {
        $sql = "SELECT * FROM personne WHERE email = ? LIMIT 1";
        $result = $this->query($sql, [$email], null, true);

        return $result ? ServiceCommerciale::toObject($result) : null;
    }

    public function verifyCredentials(string $email, string $password): ?ServiceCommerciale
    {
        $user = $this->findByEmail($email);

        if ($user && password_verify($password, $user->getPassword())) {
            return $user;
        }

        return null;
    }
}
