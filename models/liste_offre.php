<?php
require_once __DIR__ . '/../config/config.php';

class OffreModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Récupérer toutes les offres avec indication si elles sont dans la wishlist
    public function getAllOffres($id_utilisateur) {
        $sql = "SELECT o.ID_Offre, o.Titre, o.Description, 
                       CASE WHEN w.ID_Offre IS NOT NULL THEN 1 ELSE 0 END AS in_wishlist
                FROM offre_de_stage o
                LEFT JOIN wishlist w 
                  ON o.ID_Offre = w.ID_Offre AND w.ID_utilisateur = :id_utilisateur";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(":id_utilisateur", $id_utilisateur, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Ajouter à la wishlist
    public function ajouterWishlist($id_utilisateur, $id_offre) {
        $sql = "INSERT INTO wishlist (ID_utilisateur, ID_Offre, date_ajoute) 
                VALUES (:id_utilisateur, :id_offre, NOW())";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id_utilisateur', $id_utilisateur, PDO::PARAM_INT);
        $stmt->bindParam(':id_offre', $id_offre, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Retirer de la wishlist
    public function retirerWishlist($id_utilisateur, $id_offre) {
        $sql = "DELETE FROM wishlist WHERE ID_utilisateur = :id_utilisateur AND ID_Offre = :id_offre";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id_utilisateur', $id_utilisateur, PDO::PARAM_INT);
        $stmt->bindParam(':id_offre', $id_offre, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>

