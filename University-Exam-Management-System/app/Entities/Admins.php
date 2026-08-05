<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class Admins extends Entity
{
    protected $attributes = [
        'username' => null, // Identifiant unique
        'password' => null, // Mot de passe haché
    ];

    /**
     * Définir le mot de passe (avec hashage automatique).
     *
     * @param string $password
     */
    public function setPassword(string $password)
    {
        $this->attributes['password'] = password_hash($password, PASSWORD_DEFAULT);
    }

}
