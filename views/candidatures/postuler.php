<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Postuler</title>
    <link rel="stylesheet" href="../assets/candidatures/stylep.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

    <div id="navbar-container"></div>

    <form id="postulerForm" enctype="multipart/form-data">
        <label for="offre">Sélectionner une Offre :</label>
        <select id="offre" name="ID_Offre" required></select>

        <label for="motivation">Lettre de Motivation :</label>
        <textarea id="motivation" name="Lettre_Motivation" required></textarea>

        <label for="cv">Téléverser votre CV :</label>
        <input type="file" id="cv" name="CV" accept=".pdf,.doc,.docx" required>

        <button type="submit">Postuler</button>
    </form>

    <div id="message"></div>

    <script>
        $(document).ready(function () {
            $("#navbar-container").load("navbar.php");

            $.ajax({
                url: "../../controllers/postuler.php",
                type: "GET",
                dataType: "json",
                success: function (data) {
                    let options = "";
                    data.forEach(offre => {
                        options += `<option value="${offre.ID_Offre}">${offre.Titre}</option>`;
                    });
                    $("#offre").html(options);
                }
            });

            $("#postulerForm").submit(function (e) {
                e.preventDefault();
                var formData = new FormData(this);

                $.ajax({
                    url: "../../controllers/CandidatureController.php",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    dataType: "json",
                    success: function (response) {
                        $("#message").html(response.message);
                    }
                });
            });
        });
    </script>

</body>
</html>

