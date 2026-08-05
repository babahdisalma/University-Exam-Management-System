<?php

namespace App\Controllers;
use App\Models\AdminModel;
use App\Entities\Admins;

class AdminLogin_Controller extends BaseController{
    
    // Affichage de la page : LOGIN
    public function login_admin() 
{
        return view('login_admin');
}
    // Processus de Login
    public function SignIn_Process_admin()
{
    $AdminModel = new AdminModel ();

    // Récupérer les données du formulaire
    $UsernameAdmin = $this->request->getPost('username');
    $passwordAdmin = $this->request->getPost('pass');

    // Chercher l'admin dans la table admin en BD
    $User_admin = $AdminModel->login($UsernameAdmin,$passwordAdmin);

    // Vérifier si l'utilisateur existe
    if (!$User_admin) {
        return redirect()->back()->withInput()->with('general_error', 'Username or Password incorrect. Please try again.');
    }
    else {
        // Authentification réussie
        session()->set('admin', $User_admin->toArray());
        return redirect()->to('/Dashboard_admin');
    }
}
    //Processus de Logout
    public function logout_admin()
{
        session()->destroy();
        return redirect()->to('/login_admin');
}
}