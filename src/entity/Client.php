<?php

namespace App\Entity;

use App\Enum\TypePersonne;

 class Client  extends Personne {

    private $code;
    private $adresse;

    public function __construct(
        $id = null,
        $nom = null,
        $prenom = null,
        $typepersonne = 'ServiceCommerciale',
        $code = null,
        $adresse = null,  
         ) {
        parent::__construct($id, $nom, $prenom, $typepersonne);
        $this->code = $code;
        $this->adresse = $adresse;
    }
  

    public function getCode() {
        return $this->code;
    }
    public function setCode($code) {
        $this->code = $code;}
    public function getAdresse() {
        return $this->adresse;
    }
    public function setAdresse($adresse) {
        $this->adresse = $adresse;
    }



public static function toObject(array $rs): self {
        $p = parent::toObject($rs);  // crée et remplit la partie Personne avec setters
        $sc = new self();
        $sc->setCode($rs['email'] ?? null);
        $sc->setAdresse($rs['adresse'] ?? null);
        return $sc;
    }
}
