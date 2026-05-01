<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un étudiant</title>
    <link rel="stylesheet" href="../assets/etudiant/stylem.css">
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

    <div id="navbar-container"></div>

    <h2>Modifier un étudiant</h2>

    <form id="modifierForm">
        <input type="hidden" id="ID_utilisateur" name="ID_utilisateur">

        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" required><br>

        <label for="prenom">Prénom :</label>
        <input type="text" id="prenom" name="prenom" required><br>

        <label for="email">Email :</label>
        <input type="email" id="email" name="email" required><br>

        <button type="submit">Modifier</button>
    </form>

    <p id="message"></p>

    <script>
        $(document).ready(function () {
            $("#navbar-container").load("navbar.php");
        });

        document.addEventListener("DOMContentLoaded", function () {
            const form = document.getElementById("modifierForm");
            const message = document.getElementById("message");

            form.addEventListener("submit", function (event) {
                event.preventDefault();

                if (!confirm("Êtes-vous sûr de vouloir modifier cet étudiant ?")) {
                    return;
                }

                const formData = new FormData(form);

                fetch("../../controllers/modifier_etudiant.php", {
                    method: "POST",
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    message.textContent = data.message;
                    message.style.color = data.status === "success" ? "green" : "red";

                    if (data.status === "success") {
                        form.reset();
                    }
                })
                .catch(error => {
                    message.textContent = "Erreur lors de la modification.";
                    message.style.color = "red";
                });
            });
        });
    </script>

</body>
</html>
