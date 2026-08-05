<?php

namespace App\Controllers;
use App\Models\AdminCRUDModel;

class Admin_CRUD_controller extends BaseController{

    public function addUser() {
        // Récupérer les données du formulaire
        $firstName = $this->request->getPost('first_name');
        $lastName = $this->request->getPost('last_name');
        $email = $this->request->getPost('email');
        $role = $this->request->getPost('role');
        
        // Charger le modèle  
        $adminCrudModel = new AdminCRUDModel();
    
        // Ajouter l'utilisateur
        $admin = $adminCrudModel->add_user($firstName, $lastName, $email, $role);
        if ($admin) {
            return redirect()->back()->withInput()->with('general_succes', 'Utilisateur ajouté avec succès !');
        } else {
            return redirect()->back()->withInput()->with('general_error', 'ERREUR: Une erreur est survenue, veuillez réessayer.');
        }
    }
    public function updateUser(){
        // Récupérer les données du formulaire
        $userID = $this->request->getPost('user_id');
        $firstName = $this->request->getPost('first_name');
        $lastName = $this->request->getPost('last_name');
        $email = $this->request->getPost('email');
        $role = $this->request->getPost('role');

        // Charger le modèle
        $adminCRUDModel = new AdminCRUDModel();   
    
            $updateUser_Success = $adminCRUDModel->update_user($userID, $firstName, $lastName, $email, $role);
            if($updateUser_Success){
                 return redirect()->back()->withInput()->with('general_update_succes', 'Utilisateur modifié avec succès !');
            } 
        else {
            return redirect()->back()->withInput()->with('general_update_error', 'ERREUR: Une erreur est survenue !');
        }
    }
    public function deleteUser($UserID) {
        $adminCRUDModel = new AdminCRUDModel();

        // Vérifier si l'utilisateur existe avant de supprimer
        $user = $adminCRUDModel->getById($UserID);
        if ($user) {
            $adminCRUDModel->delete_user($UserID);
            return redirect()->to('/Dashboard_admin')->with('success', 'Utilisateur supprimé avec succès.');
        } else {
            return redirect()->to('/Dashboard_admin')->with('error', 'Utilisateur introuvable.');
        }
    }
    
}