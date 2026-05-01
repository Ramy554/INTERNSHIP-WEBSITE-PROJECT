<?php
require_once __DIR__ . '/../models/liste_offre.php';
require_once __DIR__ . '/../config/config.php';

session_start();
$id_utilisateur = $_SESSION['user_id'] ?? 1; // Pour test

$offreModel = new OffreModel($pdo);
$offres = $offreModel->getAllOffres($id_utilisateur);

foreach ($offres as $offre) {
    echo "<div class='offre-card'>
            <div class='offre-card-inner'>
                <div class='offre-card-front'>
                    <h3>{$offre['Titre']}</h3>
                </div>
                <div class='offre-card-back'>
                    <p>{$offre['Description']}</p>";

    if ($offre['in_wishlist']) {
        echo "<button class='remove-wishlist' data-id='{$offre['ID_Offre']}'>❤️ Retirer</button>";
    } else {
        echo "<button class='add-wishlist' data-id='{$offre['ID_Offre']}'>🤍 Ajouter</button>";
    }

    echo "    </div>
            </div>
          </div>";
}
?>
