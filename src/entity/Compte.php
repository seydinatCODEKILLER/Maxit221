<?php
namespace App\Entity;


use App\Core\Abstract\AbstractEntity;
use App\Enum\TypeCompte;
use App\Enum\TypeStatut;

abstract class Compte extends AbstractEntity
{
    protected $id;
    protected $id_personne;
     protected $telephone;
     protected $solde;
     protected TypeStatut $statut;
     protected TypeCompte $type_compte;

    public function __construct($id = null, $id_personne = null,$telephone=null,$solde=null,
    $statut=TypeStatut::ACTIF,$type_compte=TypeCompte::PRINCIPAL)
    {
        $this->id = $id;
        $this->id_personne = $id_personne;
        $this->telephone=$telephone;
        $this->solde=$solde;
        $this->statut=$statut;
        $this->type_compte=$type_compte;

    }
// Getters et Setters
public function getId()
{
    return $this->id;
}
public function setId($id)
{
    $this->id = $id;
    return $this;
}

public function getIdPersonne(): mixed
{
    return $this->id_personne;
}
public function setIdPersonne($id_personne)
{
    $this->id_personne = $id_personne;
}

public function getTelephone()
{
    return $this->telephone;
}
public function setTelephone($telephone)
{
    $this->telephone = $telephone;
}

public function getSolde()
{
    return $this->solde;
}
public function setSolde($solde)
{
    $this->solde = $solde;
}

public function getStatut(): TypeStatut
{
    return $this->statut;
}
public function setStatut(TypeStatut $statut)
{
    $this->statut = $statut;
}

public function getTypeCompte(): TypeCompte
{
    return $this->type_compte;
}
public function setTypeCompte(TypeCompte $type_compte)
{
    $this->type_compte = $type_compte;
}

// Méthode toObject
public static function toObject(array $rs): static
{
    $p = new static();
    $p->setId($rs['id'] ?? null);
    $p->setIdPersonne($rs['id_personne'] ?? null);
    $p->setTelephone($rs['telephone'] ?? null);
    $p->setSolde($rs['solde'] ?? null);
    $p->setStatut(isset($rs['statut']) ? TypeStatut::from($rs['statut']) : null);
    $p->setTypeCompte(isset($rs['type_compte']) ? TypeCompte::from($rs['type_compte']) : null);
    return $p;
}



}