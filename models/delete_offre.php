<?php
require_once __DIR__ . '/../config/config.php';

class Entreprise {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getEntrepriseId($nomEntreprise) {
        $stmt = $this->pdo->prepare("SELECT ID_entreprise FROM entreprise WHERE Nom = ?");
        $stmt->execute([$nomEntreprise]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function supprimerOffresParEntreprise($idEntreprise) {
        $stmt = $this->pdo->prepare("DELETE FROM offre_de_stage WHERE ID_entreprise = ?");
        return $stmt->execute([$idEntreprise]);
    }
}
?>
