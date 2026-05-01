<?php
require_once __DIR__ . '/../config/config.php';

class CandidatureModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function postuler($ID_utilisateur, $ID_Offre, $Lettre_Motivation, $cv_name) {
        $Date_postule = date("Y-m-d");
        $stmt = $this->pdo->prepare("INSERT INTO candidature (ID_utilisateur, ID_Offre, Date_postule, Lettre_Motivation, CV) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$ID_utilisateur, $ID_Offre, $Date_postule, $Lettre_Motivation, $cv_name]);
    }
}
?>
