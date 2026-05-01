<?php
require_once __DIR__ . '/../config/config.php';

class EtudiantModel {
    private $db;

    public function __construct() {
        global $pdo;
        $this->db = $pdo;
    }

    public function deleteEtudiant($nom, $prenom) {
        $stmt = $this->db->prepare("DELETE FROM utilisateur WHERE Nom = ? AND Prenom = ?");
        return $stmt->execute([$nom, $prenom]);
    }
}
?>
