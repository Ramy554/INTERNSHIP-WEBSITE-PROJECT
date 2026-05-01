<?php
require_once __DIR__ . '/../config/config.php';

class OffreModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getOffres($user_id, $titre = "") {
        $sql = "SELECT e.Nom AS entreprise, o.Titre AS offre, c.Date_postule, c.Lettre_Motivation 
                FROM candidature c
                JOIN offre_de_stage o ON c.ID_Offre = o.ID_Offre
                JOIN entreprise e ON o.ID_entreprise = e.ID_entreprise
                WHERE c.ID_utilisateur = ?";
                
        if (!empty($titre)) {
            $sql .= " AND o.Titre LIKE ?";
        }

        $stmt = $this->pdo->prepare($sql);
        if (!empty($titre)) {
            $titre = "%" . $titre . "%";
            $stmt->execute([$user_id, $titre]);
        } else {
            $stmt->execute([$user_id]);
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
