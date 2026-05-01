<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/entreprise/stylem.css">
    <title>Modifier une entreprise</title>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../assets/scriptm.js"></script>
</head>
<body>

    <!-- Barre de navigation -->
    <div id="navbar-container"></div>

    <div class="container">
        <h2>Modifier une entreprise</h2>
        <form id="modificationForm" action="../controllers/EntrepriseController.php" method="post">
            <label for="id_entreprise">ID de l'entreprise :</label>
            <input type="number" id="id_entreprise" name="id_entreprise" required>

            <label for="nom">Nom de l'entreprise :</label>
            <input type="text" id="nom" name="nom" required>

            <label for="description">Description :</label>
            <textarea id="description" name="description" rows="4" required></textarea>

            <label for="email">Email de contact :</label>
            <input type="email" id="email" name="email" required>

            <label for="telephone">Téléphone de contact :</label>
            <input type="tel" id="telephone" name="telephone" required>

            <label for="adresse">Adresse :</label>
            <input type="text" id="adresse" name="adresse" required>

            <button type="submit">Enregistrer les modifications</button>
        </form>

        <div id="message"></div>
    </div>

</body>
</html>
