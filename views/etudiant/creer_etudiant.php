<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/etudiant/stylec.css">
    <title>Inscription</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Charger dynamiquement la navbar
            $("#navbar-container").load("navbar.php");

            $("#registerForm").submit(function(event) {
                event.preventDefault(); 

                let formData = new FormData(this);

                fetch("../../controllers/creer_etudiant.php", {
                    method: "POST",
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    $("#message").text(data.message);
                    if (data.status === "success") {
                        $("#registerForm")[0].reset();
                    }
                })
                .catch(error => {
                    console.error("Erreur:", error);
                    $("#message").text("Erreur lors de l'inscription.");
                });
            });
        });
    </script>
</head>
<body>
    <!-- Barre de navigation -->
    <div id="navbar-container"></div>

    <h2>Créer un compte</h2>
    <form id="registerForm" method="POST">
        <fieldset>
            <legend>Informations personnelles</legend>
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" required><br><br>

            <label for="prenom">Prénom :</label>
            <input type="text" id="prenom" name="prenom" required><br><br>

            <label for="email">Email :</label>
            <input type="email" id="email" name="email" required><br><br>

            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password" required minlength="6"><br><br>
        </fieldset>
        <button type="submit">S'inscrire</button>
    </form>
    <p id="message"></p>
</body>
</html>
