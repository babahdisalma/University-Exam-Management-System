
    // Afficher le formulaire pour ajouter un nouvel utilisateur
    $(".add-new").click(function () {
        $("#addStudentForm").slideDown();
        $("#updateStudentForm").slideUp(); // Cacher le formulaire de mise à jour si ouvert
        $("#addStudentForm form")[0].reset(); // Réinitialiser le formulaire d'ajout
        $("#addStudentForm input[name='role']").prop("checked", false); // Réinitialiser les boutons radio
    });

    // Cacher le formulaire d'ajout quand on clique sur "Cancel"
    $("#btnCancel").click(function () {
        $("#addStudentForm").slideUp();
    });

    // Modification d'une ligne (afficher les données du formulaire)
    var editingRow = null; // Variable pour garder la ligne en cours d'édition
    $(document).on("click", ".edit", function () {
        // Afficher le formulaire de mise à jour
        $("#updateStudentForm").slideDown();
        // Récupérer les données de la ligne à modifier
        editingRow = $(this).closest("tr");
        var id = editingRow.find("td:nth-child(1)").text();
        var firstName = editingRow.find("td:nth-child(2)").text();
        var lastName = editingRow.find("td:nth-child(3)").text();
        var email = editingRow.find("td:nth-child(4)").text();

        // Remplir les champs du formulaire avec les données existantes
        $("#update_user_id").val(id);
        $("#update_first_name").val(firstName);
        $("#update_last_name").val(lastName);
        $("#update_email").val(email);

        // Cacher le formulaire d'ajout
        $("#addStudentForm").slideUp();
    });

    // Cacher le formulaire de mise à jour lorsque "Cancel" est cliqué
    $("#btnCancel2").click(function () {
        $("#updateStudentForm").slideUp();
    });
    
