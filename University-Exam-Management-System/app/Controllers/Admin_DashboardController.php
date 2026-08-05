<?php

namespace App\Controllers;
use App\Models\AdminCRUDModel;

class Admin_DashboardController extends BaseController{
    // Dashboard Admin:
    public function adminDashboard(){
        $adminCRUDModel = new AdminCRUDModel();

        // Récupérer tous les utilisateurs
        $users = $adminCRUDModel->getAll();

        // Charger la vue et transmettre les données
        return view('dashboardAdmin', ['users' => $users]);
    }
}