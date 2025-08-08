<?php
namespace App\Entity;


use App\Core\Abstract\AbstractEntity;

abstract class Personne extends AbstractEntity
{
    protected $id;
    protected $nom;
    protected $prenom;
    protected $typepersonne;

    public function __construct($id = null, $nom = null, $prenom = null, $email = null, $password = null, $typepersonne = null)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->typepersonne = $typepersonne;
    }

    public function setid($id)
    {
        $this->id = $id;
    }
    public function getId()  {
        return $this->id;
    }
    public function setNom($nom)
    {
        $this->nom = $nom;
    }
    public function getNom()  {
        return $this->nom;
    }
    public function setPrenom($prenom)
    {
        $this->prenom = $prenom;
    }
    public function getPrenom()  {
        return $this->prenom;
    }
    public function setTypePersonne($typePersonne)
    {
        $this->typepersonne = $typePersonne;
    }

    public  function toArray(): array
    {
        return [
            'id' => $this->getId(),
            'nom' => $this->getNom(),
            'prenom' => $this->getPrenom(),
        ];
    }
    public static function toObject(array $rs): static
    {
        $p = new static();
        $p->setId($rs['id'] ?? null);
        $p->setNom($rs['nom'] ?? null);
        $p->setPrenom($rs['prenom'] ?? null);
        $p->setTypepersonne($rs['type_personne'] ?? null);
        return $p;
    }
}
