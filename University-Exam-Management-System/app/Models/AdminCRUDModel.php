<?php
namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Database\Query;

class AdminCRUDModel extends Model {

    // Ajouter un nouvel utilisateur
    public function add_user($firstName, $lastName, $academicEmail, $roleId) {
        // Vérifier si un utilisateur avec le même email académique existe déjà
        $builder = $this->db->table('users');
        $existingUser = $builder->select('UserID')->where('AcademicEmail', $academicEmail)->get()->getRow();
    
        if ($existingUser) {
            return false; // Retourne false si l'utilisateur existe déjà
        }
        // Insérer directement dans la table users
        $data = [
            'FirstName' => $firstName,
            'LastName' => $lastName,
            'AcademicEmail' => $academicEmail,
            'RoleID' => $roleId
        ];
    
        return $builder->insert($data);
    }
    

    // Récupérer tous les utilisateurs
    public function getAll() : array {
        $builder = $this->db->table('users');
        $builder->select('UserID,FirstName, LastName, AcademicEmail');
        $query = $builder->get();
       // Retourner un tableau 
       return $query->getResultArray();
    }
    

    // Récupérer un utilisateur par son ID
    public function getById($UserID) {
        return $this->db->table('users')
                        ->where('UserID', $UserID)
                        ->get()
                        ->getRowArray();
    }
    
    // Mettre à jour un utilisateur existant
    public function update_user($userID, $firstName, $lastName, $email, $role) {
        return $this->db->table('users')
            ->where('UserID', $userID)
            ->update([
                'FirstName' => $firstName,
                'LastName' => $lastName,
                'AcademicEmail' => $email,
                'RoleID' => $role
            ]);
    }
    
    
    
    

// Supprimer un utilisateur
public function delete_user($UserID) {
    return $this->db->table('users')->delete(['UserID' => $UserID]);
}
}