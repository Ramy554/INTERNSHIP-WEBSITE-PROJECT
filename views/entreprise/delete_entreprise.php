<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer une Entreprise</title>
    <link rel="stylesheet" href="../assets/entreprise/styled.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
</head>
<body>

    <!-- Barre de navigation dynamique -->
    <div id="navbar-container"></div>

    <div class="container">
        <div class="glassmorphism-form">
            <h2>Supprimer une entreprise</h2>
            <div class="mb-3">
                <label for="nomEntreprise" class="form-label">Nom de l'entreprise :</label>
                <input type="text" class="form-control" id="nomEntreprise" placeholder="Entrez le nom">
            </div>
            <button class="btn btn-delete w-100" onclick="deleteCompany()">Supprimer</button>
            <p id="message" class="mt-3"></p>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Charger dynamiquement la barre de navigation
            $("#navbar-container").load("navbar.php");
        });

        function deleteCompany() {
            let nom = document.getElementById("nomEntreprise").value;

            if (nom.trim() === "") {
                $("#message").text("Veuillez entrer un nom d'entreprise.");
                return;
            }

            $.ajax({
                url: "http://localhost/monsite/projet_gestion_stages/controllers/delete_entreprise.php",
                type: "POST",
                data: { nom: nom },
                dataType: "json",
                success: function(response) {
                    $("#message").text(response.message);
                },
                error: function(xhr, status, error) {
                    $("#message").text("Erreur lors de la suppression.");
                    console.error("Erreur AJAX:", error);
                }
            });
        }
    </script>
</body>
</html>