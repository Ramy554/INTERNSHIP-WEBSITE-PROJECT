<?php
require_once __DIR__ . '/../config/config.php';

class Pilote {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function rechercherPilote($nom, $prenom) {
        $stmt = $this->pdo->prepare("SELECT * FROM utilisateur WHERE Nom = :nom AND Prenom = :prenom");
        $stmt->execute(["nom" => $nom, "prenom" => $prenom]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
