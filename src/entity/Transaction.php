<?php

namespace App\Entity;

use App\Core\Abstract\AbstractEntity;
use App\Enum\StatutTransaction;
use App\Enum\TypeCompte;
use App\Enum\TypeStatut;
use App\Enum\TypeTransaction;

 class Transaction extends AbstractEntity
{
    private $id;
    private $date_transaction;
     private $montant;
     private $compte_source;
     private $compte_destinatoion;
     private StatutTransaction $statut;
     private $type;

    public function __construct($id = null, $date_transaction = null,$montant=null,$compte_source=null
    ,$compte_destinatoion=null,$statut=StatutTransaction::EFFECTUER,$type=null)
    {
        $this->id = $id;
        $this->date_transaction = $date_transaction;
        $this->montant=$montant;
        $this->compte_source=$compte_source;
        $this->compte_destinatoion=$compte_destinatoion;
        $this->type=$type;
        $this->statut=$statut;

    }

public function getId()
{
    return $this->id;
}
public function setId($id)
{
    $this->id = $id;
}

public function getDateTransaction()
{
    return $this->date_transaction;
}
public function setDateTransaction($date_transaction)
{
    $this->date_transaction = $date_transaction;
}

public function getMontant()
{
    return $this->montant;
}
public function setMontant($montant)
{
    $this->montant = $montant;
}

public function getCompteSource()
{
    return $this->compte_source;
}
public function setCompteSource($compte_source)
{
    $this->compte_source = $compte_source;
}

public function getCompteDestinatoion()
{
    return $this->compte_destinatoion;
}
public function setCompteDestinatoion($compte_destinatoion)
{
    $this->compte_destinatoion = $compte_destinatoion;
}

public function getStatut(): StatutTransaction
{
    return $this->statut;
}
public function setStatut(StatutTransaction $statut)
{
    $this->statut = $statut;
}

public function getType()
{
    return $this->type;
}
public function setType(TypeTransaction $type)
{
    $this->type = $type;
}

// Méthode toObject
public static function toObject(array $rs): self
{
    $p = new self();
    $p->setId($rs['id'] ?? null);
    $p->setDateTransaction($rs['date_transaction'] ?? null);
    $p->setMontant($rs['montant'] ?? null);
    $p->setCompteSource($rs['compte_source'] ?? null);
    $p->setCompteDestinatoion($rs['compte_destination'] ?? null);
    $p->setStatut(isset($rs['statut']) ? StatutTransaction::from($rs['statut']) : null);
    $p->setType(isset($rs['type']) ? TypeTransaction::from($rs['type']) : null);
    return $p;
}

}