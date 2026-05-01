<?php
require_once __DIR__ . '/../config/config.php';

class OffreModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllOffres() {
        $stmt = $this->pdo->query("SELECT ID_Offre, Titre FROM offre_de_stage");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>

