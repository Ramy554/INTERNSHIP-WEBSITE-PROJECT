<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/etudiant/styler.css">
    <title>Recherche Étudiants</title>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div id="navbar-container"></div>
    
    <h2>Rechercher un Étudiant</h2>

    <form id="searchForm">
        <label for="filter">Rechercher par :</label>
        <select id="filter" name="filter">
            <option value="all">Tout</option>
            <option value="custom">Nom, prénom ou email</option>
        </select>

        <input type="text" id="search" name="search" placeholder="Ex: Jean Dupont" style="display: none;">
        <button type="submit">Rechercher</button>
    </form>

    <h2>Résultats :</h2>
    <table border="1">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Compétences</th>
            </tr>
        </thead>
        <tbody id="results"></tbody>
    </table>

    <script>
        $(document).ready(function() {
            // Charger la barre de navigation
            $("#navbar-container").load("navbar.php");

            // Afficher ou cacher le champ de recherche selon le filtre sélectionné
            $('#filter').change(function() {
                if ($(this).val() === 'custom') {
                    $('#search').show();
                } else {
                    $('#search').hide().val("");
                }
            });

            // Charger tous les étudiants au chargement de la page
            function chargerEtudiants() {
                $.ajax({
                    url: '../../controllers/recherche_etudiant.php',
                    type: 'GET',
                    success: function(response) {
                        $('#results').html(response);
                    },
                    error: function(xhr, status, error) {
                        console.error("Erreur AJAX :", status, error);
                    }
                });
            }

            chargerEtudiants(); // Chargement initial

            // Gérer la soumission du formulaire pour rechercher des étudiants
            $('#searchForm').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    url: '../../controllers/recherche_etudiant.php',
                    type: 'GET',
                    data: $(this).serialize(),
                    success: function(response) {
                        $('#results').html(response);
                    },
                    error: function(xhr, status, error) {
                        console.error("Erreur AJAX :", status, error);
                    }
                });
            });
        });
    </script>
</body>
</html>
