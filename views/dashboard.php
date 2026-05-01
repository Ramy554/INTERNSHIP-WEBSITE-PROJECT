<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord</title>
    <script src="cookies.js"></script>
    <link rel="stylesheet" href="assets/authentif/styled.css">
</head>
<body>

    <?php 
    
    include "navbar.php"; 
    ?>

    <div class="text-container">
        <img src="assets/authentif/a.png" alt="Illustration rôle" class="role-image">
        
        <?php 
        // Récupération du rôle depuis la session
        $Role = isset($_SESSION['role']) ? ucfirst(strtolower($_SESSION['role'])) : '';

        // Affichage selon le rôle
        if ($Role === "Admin") {
            echo "<h2>Bienvenue, admin. Vous avez le contrôle total sur la gestion des stages, étudiants et pilotes.</h2>";
        } elseif ($Role === "Pilote") {
            echo "<h2>Bienvenue, pilote. Vous pouvez superviser les stages et aider les étudiants dans leur parcours.</h2>";
        } elseif ($Role === "Etudiant") {
            echo "<h2>Bienvenue sur votre espace étudiant. Consultez vos stages et postulez aux offres.</h2>";
        } else {
            echo "<h2>Rôle non reconnu. Veuillez contacter l'administrateur.</h2>";
        }
        ?>
    </div>

    <script src="../assets/script.js"></script>
</body>
</html>
