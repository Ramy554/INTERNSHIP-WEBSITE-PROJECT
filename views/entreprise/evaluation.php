<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/entreprise/stylee.css">
    <title>Évaluation des entreprises</title>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

    <div id="navbar-container"></div>

    <div class="container">
        <h2>Évaluer une entreprise</h2>
        <form id="evaluationForm">
            <input type="email" name="email" id="email" placeholder="Votre email" required>
            <input type="text" name="entreprise" id="entreprise" placeholder="Nom de l'entreprise" required>
            <label for="note">Note (1 à 5) :</label>
            <input type="number" id="note" name="note" min="1" max="5" required>
            <textarea name="commentaire" id="commentaire" rows="4" placeholder="Votre commentaire..." required></textarea>
            <button type="submit">Envoyer</button>
        </form>
        <p id="message"></p>
    </div>

    <script>
        $(document).ready(function() {
            $("#navbar-container").load("navbar.php");

            $("#evaluationForm").submit(function(event) {
                event.preventDefault();
                let formData = $(this).serialize(); // Envoyer les données en format texte

                $.ajax({
                    url: "http://localhost/monsite/projet_gestion_stages/controllers/evaluation.php",
                    type: "POST",
                    data: formData,
                    dataType: "json",
                    success: function(response) {
                        let message = $("#message");
                        console.log("Réponse du serveur :", response);

                        switch (response.status) {
                            case "success":
                                message.text("✅ Évaluation enregistrée avec succès !").css("color", "green");
                                $("#evaluationForm")[0].reset();
                                break;
                            case "user_not_found":
                                message.text("❌ Erreur : utilisateur non trouvé.").css("color", "red");
                                break;
                            case "entreprise_not_found":
                                message.text("❌ Erreur : entreprise non trouvée.").css("color", "red");
                                break;
                            case "invalid_data":
                                message.text("❌ Données invalides. Vérifiez vos informations.").css("color", "red");
                                break;
                            case "pdo_not_defined":
                                message.text("❌ Erreur interne : connexion PDO non définie.").css("color", "red");
                                break;
                            case "pdo_exception":
                                message.text("❌ Erreur interne du serveur (PDO).").css("color", "red");
                                break;
                            default:
                                message.text("❌ Erreur lors de l'enregistrement.").css("color", "red");
                        }
                    },
                        error: function(jqXHR, textStatus, errorThrown) {
                                  console.error("Erreur AJAX :", textStatus, errorThrown);
                                  console.log("Réponse brute du serveur :", jqXHR.responseText);
                                  $("#message").text("❌ Erreur serveur : Vérifiez la console.").css("color", "red");
                                }

                });
            });
        });
    </script>

</body>
</html>
