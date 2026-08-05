<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!----->
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="assets/css/dashAdmin.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap JS (avec bundle pour inclure Popper.js) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <!---->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            display: flex;
            min-height: 100vh;
            background-color: #f5f7fa;
        }

        .sidebar {
            width: 250px;
            background-color: #f4f4f4;
            border-right: 1px solid #ddd;
            position: fixed;
            height: 100vh;
        }

        .sidebar-header {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-icon {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin-right: 20px;
        }

        .logo-text {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }

        .menu {
            margin-top: 20px;
        }

        .menu ul {
            list-style-type: none;
            padding: 0;
        }

        .menu li {
            margin: 10px 0;
        }

        .menu a {
            text-decoration: none;
            color: #333;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            transition: background-color 0.3s, color 0.3s;
        }

        .menu a:hover {
            background-color: #00cfff;
            color: #fff;
        }

        .icon {
            margin-right: 20px;
            font-size: 18px;
        }
        .menu ul li a i {
        margin-right: 10px; /* Ajuste la valeur pour plus ou moins d'espace */
}
        .main-content {
            margin-left: 250px;
            padding: 20px;
            flex: 1;
        }

        .table-wrapper {
            background: #fff;
            padding: 20px;    
            box-shadow: 0 1px 1px rgba(0, 0, 0, .05);
            margin-top: 20px;
        }

        .table-title {
            padding-bottom: 10px;
            margin-bottom: 10px;
        }

        .table-title .add-new {
            float: right;
            font-size: 12px;
            border-radius: 50px;
        }

        table.table td a {
            cursor: pointer;
            margin: 0 5px;
        }

        table.table td a.add {
            color: #27c46b;
        }

        table.table td a.edit {
            color: #ffc107;
        }

        table.table td a.delete {
            color: #e34724;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                
                <span class="logo-text">WELCOME ADMIN ! </span>
            </div>
        </div>
        <nav class="menu">
            <ul>
                <li><a href="#"><i class="fa-solid fa-house"></i> Dashboard</a></li>
                <li><a href="#"><i class="fa-solid fa-user"></i>Profil</a></li>
                <li><a href="<?= site_url('logout_admin') ?>"><span><i class="fa-solid fa-right-from-bracket"></i></span> Logout</a></li>
            </ul>
        </nav>
    </aside>

    <!-- Main Content -->
<div class="main-content">
    <div class="table-wrapper">
        <div class="table-title">
            <div class="row">
                <div class="col-sm-8"><h2><b>USER DETAILS</b></h2></div>
                
                <div class="col-sm-4">
                    <button type="button" class="btn btn-info add-new"><i class="fa fa-plus"></i> Add New</button>
                </div>
            </div>
        </div>
        <!-- Affichage des erreurs générales -->
<?php if (session('general_error')): ?>
    <!-- Modal -->
    <div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-black" id="errorModalLabel">INFORMATION</h5>
                    <button type="button" class="btn-close" aria-label="Close"></button>
                </div>
                <div class="modal-body text-danger">
                    <?= session('general_error'); ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>
    <?php elseif (session('general_update_error')):?>
    <!-- Modal for updating (error)-->
    <div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-black" id="errorModalLabel">INFORMATION</h5>
                    <button type="button" class="btn-close" aria-label="Close"></button>
                </div>
                <div class="modal-body text-danger">
                    <?= session('general_update_error'); ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>
    <?php elseif (session('general_update_succes')):?>
    <!-- Modal for updating (success) -->
    <div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-black" id="errorModalLabel">INFORMATION</h5>
                    <button type="button" class="btn-close" aria-label="Close"></button>
                </div>
                <div class="modal-body text-success">
                    <?= session('general_update_succes'); ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>
    <?php elseif (session('general_succes')):?>
    <!-- Modal -->
    <div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-black" id="errorModalLabel">INFORMATION</h5>
                    <button type="button" class="btn-close" aria-label="Close"></button>
                </div>
                <div class="modal-body text-success">
                    <?= session('general_succes'); ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
    <!-- Table des utilisateurs -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><b><?= esc($user['UserID']) ?></b></td>
                            <td><?= esc($user['FirstName']) ?></td>
                            <td><?= esc($user['LastName']) ?></td>
                            <td><?= esc($user['AcademicEmail']) ?></td>
                            <td>
                                <a class="edit" title="Edit" ><i class="material-icons">&#xE254;</i></a>
                                <a class="delete" title="Delete" href="<?= site_url('delete/' . $user['UserID']) ?>"><i class="material-icons">&#xE872;</i></a>
                            </td> 
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4">No users found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
        <!-- Formulaire caché pour ajouter un utilisateur -->
<div id="addStudentForm" style="display: none; margin-top: 20px;" class="col-md-6">
    <h3>Add New User</h3>
    <form id="addForm" method="POST" action="add_User">
        <div class="form-group">
            <label for="first_name">First name:</label>
            <input type="text" name="first_name" id="first_name" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="last_name">Last name:</label>
            <input type="text" name="last_name" id="last_name" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="role">Role</label><br>
            <input type="radio" id="etudiant" name="role" value="1">
            <label for="etudiant">Étudiant</label><br>
            <input type="radio" id="prof" name="role" value="2">
            <label for="prof">Professeur</label>
        </div>
        <br>
        <button type="submit" class="btn btn-success">Save</button>
        <button type="button" id="btnCancel" class="btn btn-secondary">Cancel</button>
    </form>
</div>

<!-- Formulaire caché pour mise à jour un utilisateur -->
<div id="updateStudentForm" style="display: none; margin-top: 20px;" class="col-md-6">
    <h3>Update User</h3>
    <form id="updateForm" method="POST" action="updateUser">
        <!-- Champ caché pour l'ID de l'utilisateur -->
         
        <input type="hidden" name="user_id" id="update_user_id">

        <div class="form-group">
            <label for="update_first_name">First name:</label>
            <input type="text" name="first_name" id="update_first_name" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="update_last_name">Last name:</label>
            <input type="text" name="last_name" id="update_last_name" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="update_email">Email:</label>
            <input type="email" name="email" id="update_email" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="update_role">Role</label><br>
            <input type="radio" id="update_etudiant" name="role" value="1">
            <label for="update_etudiant">Étudiant</label><br>
            <input type="radio" id="update_prof" name="role" value="2">
            <label for="update_prof">Professeur</label>
        </div>
        <br>
        <button type="submit" class="btn btn-success">Update</button>
        <button type="button" id="btnCancel2" class="btn btn-secondary">Cancel</button>
    </form>
</div>

</div>

    <script>
        // Afficher la pop-up d'erreur automatiquement au chargement de la page
        var errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
        errorModal.show();
    </script>
    <script src="assets/js/scriptAdmin.js"></script>
    </div>
</body>
</html>