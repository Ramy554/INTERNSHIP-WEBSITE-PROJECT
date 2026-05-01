<?php
// === FICHIER : models/StatistiquesModel.php ===
require_once __DIR__ . '/../config/config.php';
 // on inclut la config avec $pdo


class StatistiquesModel {
    private $db;

    public function __construct() {
        global $pdo; // utilisation de la variable $pdo définie dans config.php
        $this->db = $pdo;
    }

    public function getRepartitionParCompetence() {
        $sql = "SELECT competences, COUNT(*) as total FROM offre_de_stage GROUP BY competences";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRepartitionParDuree() {
        $sql = "SELECT DATEDIFF(Date_fin, Date_debut) AS duree, COUNT(*) AS total FROM offre_de_stage GROUP BY duree";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTopWishlist() {
        $sql = "SELECT o.Titre, COUNT(w.ID_Offre) AS total FROM wishlist w
                JOIN offre_de_stage o ON o.ID_Offre = w.ID_Offre
                GROUP BY w.ID_Offre ORDER BY total DESC LIMIT 5";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>