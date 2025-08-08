<?php

namespace App\Entity;


class ServiceCommerciale  extends Personne
{

    private $email;
    private $password;

    public function __construct(
        $id = null,
        $nom = null,
        $prenom = null,
        $typepersonne = 'ServiceCommerciale',
        $email = null,
        $password = null,
    ) {
        parent::__construct($id, $nom, $prenom, $typepersonne);
        $this->email = $email;
        $this->password = $password;
    }


    public function getEmail()
    {
        return $this->email;
    }
    public function setEmail($email)
    {
        $this->email = $email;
    }
    public function getPassword()
    {
        return $this->password;
    }
    public function setPassword($password)
    {
        $this->password = $password;
    }

    public function toArray(): array
    {
        $parentArray = parent::toArray();
        return array_merge($parentArray, [
            'email' => $this->getEmail(),
            'password' => $this->getPassword(),
        ]);
    }

public static function toObject(array $rs): static
{
    $sc = parent::toObject($rs);

    $sc->setEmail($rs['email'] ?? null);
    $sc->setPassword($rs['password'] ?? null);

    return $sc;
}
}
