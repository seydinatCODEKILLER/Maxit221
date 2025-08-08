<?php

namespace App\Entity;


use App\Enum\TypeCompte;
use App\Enum\TypeStatut;

class Secodaire extends Compte
{


    public function __construct(
        $id = null,
        $id_personne = null,
        $telephone = null,
        $solde = null,
        $statut = TypeStatut::ACTIF,
        $type_compte = TypeCompte::SECONDAIRE
    ) {
        parent::__construct($id, $id_personne, $telephone, $solde, $statut, $type_compte);
    }

    public static function toObject(array $rs): self
    {
        $c = parent::toObject($rs);
        return $c;
    }
}
