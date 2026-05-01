<?php
require_once __DIR__ . '/../config/config.php';

class Pilote {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function supprimerPilote($nom, $prenom) {
        $sql = "DELETE FROM utilisateur WHERE nom = :nom AND prenom = :prenom";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(":nom", $nom);
        $stmt->bindParam(":prenom", $prenom);
        return $stmt->execute();
    }
}
?>
