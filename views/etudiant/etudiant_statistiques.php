<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques Étudiant</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <h2>Statistiques de l'Étudiant</h2>

    <label for="etudiant_id">ID Étudiant :</label>
    <input type="number" id="etudiant_id" placeholder="Entrez l'ID de l'étudiant">
    <button onclick="chargerStatistiques()">Rechercher</button>

    <div id="resultat">
        <p>Veuillez entrer un ID pour voir les statistiques.</p>
    </div>

    <script>
        function chargerStatistiques() {
            let id = document.getElementById('etudiant_id').value;
            if (id === '') {
                document.getElementById('resultat').innerHTML = "<p style='color:red;'>Veuillez entrer un ID valide.</p>";
                return;
            }

            let xhr = new XMLHttpRequest();
            xhr.open("GET", "../../controllers/consulter.php?id=" + id, true);
            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    document.getElementById('resultat').innerHTML = xhr.responseText;
                }
            };
            xhr.send();
        }
    </script>

</body>
</html>
