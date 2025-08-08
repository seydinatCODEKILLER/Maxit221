<?php

namespace App\Entity;


use App\Enum\TypeCompte;
use App\Enum\TypeStatut;

class Principal extends Compte
{
    protected $cin;
    protected $photo_recto;
    protected $photo_verso;

    public function __construct(
        $id = null,
        $id_personne = null,
        $telephone = null,
        $solde = null,
        $statut = TypeStatut::ACTIF,
        $type_compte = TypeCompte::PRINCIPAL,
        $cin = null,
        $photo_recto = '',
        $photo_verso = ''
    ) {
        parent::__construct($id, $id_personne, $telephone, $solde, $statut, $type_compte);
        $this->cin = $cin;
        $this->photo_recto = $photo_recto;
        $this->photo_verso = $photo_verso;
    }
    public function getCin()
    {
        return $this->cin;
    }
    public function setCin($cin)
    {
        $this->cin = $cin;
    }

    public function getPhotoRecto(): mixed
    {
        return $this->photo_recto;
    }
    public function setPhotoRecto($photo_recto)
    {
        $this->photo_recto = $photo_recto;
    }

    public function getPhotoVerso()
    {
        return $this->photo_verso;
    }
    public function setPhotoVerso($photo_verso)
    {
        $this->photo_verso = $photo_verso;
    }


    public static function toObject(array $rs): static
    {
        $p = parent::toObject($rs);
        $p->setCin($rs['cin'] ?? null);
        $p->setPhotoRecto($rs['photo_recto'] ?? null);
        $p->setPhotoVerso($rs['photo_verso'] ?? null);
        return $p;
    }
}
