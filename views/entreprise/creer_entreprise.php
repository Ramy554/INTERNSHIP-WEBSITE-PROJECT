<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/entreprise/stylec.css">
    <title>Créer une entreprise</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

    <div id="navbar-container"></div>

    <div class="container">
        <h2>Créer une entreprise</h2>
        <form id="entrepriseForm">
            <label for="nom">Nom de l'entreprise :</label>
            <input type="text" id="nom" name="nom" required>

            <label for="description">Description :</label>
            <textarea id="description" name="description" required></textarea>

            <label for="email">Email de contact :</label>
            <input type="email" id="email" name="email" required>

            <label for="adresse">Adresse :</label>
            <input type="text" id="adresse" name="adresse" required>

            <label for="telephone">Téléphone de contact :</label>
            <input type="tel" id="telephone" name="telephone" required>

            <label for="domaine">Domaine d'activité :</label>
            <input type="text" id="domaine" name="domaine" required>

            <button type="submit">Créer</button>
        </form>

        <p id="message"></p>
    </div>

    <script src="script.js"></script>
</body>
</html>
