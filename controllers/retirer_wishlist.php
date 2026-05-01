<?php
require_once __DIR__ . '/../models/liste_offre.php';
require_once __DIR__ . '/../config/config.php';

session_start();
$id_utilisateur = $_SESSION['user_id'] ?? 1;
$id_offre = $_POST['id_offre'] ?? null;

if ($id_offre) {
    $offreModel = new OffreModel($pdo);
    if ($offreModel->retirerWishlist($id_utilisateur, $id_offre)) {
        echo "Offre retirée de la wishlist.";
    } else {
        echo "Erreur lors de la suppression.";
    }
} else {
    echo "ID manquant.";
}
?>
