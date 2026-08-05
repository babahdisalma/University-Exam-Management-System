<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\Admins;

class AdminModel extends Model
{
    protected $table = 'admins';
    protected $primaryKey = 'username';
    protected $returnType = Admins::class; // Utilisation de l’entité Admin
    protected $allowedFields = ['username', 'password'];

    /**
     * Vérifie les informations de connexion d’un administrateur.
     *
     * @param string $username
     * @param string $password
     * @return bool|Admins
     */
    public function login(string $username, string $password)
    {
        // Récupérer l'admin par son username
        $admins = $this->where('username', $username)->first();
        

        if ($admins && password_verify($password, $admins->password)) {
            return $admins; // Connexion réussie
        }

        return false; // Échec de la connexion
    }
}
