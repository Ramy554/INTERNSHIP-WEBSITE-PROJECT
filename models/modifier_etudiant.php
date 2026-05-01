<?php
require_once __DIR__ . '/../config/config.php';
class EtudiantModel {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    public function getEtudiantById($ID_utilisateur) {
        $stmt = $this->db->prepare("SELECT ID_utilisateur, Nom, Prenom, Email FROM utilisateur WHERE ID_utilisateur = ?");
        $stmt->execute([$ID_utilisateur]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateEtudiant($ID_utilisateur, $nom, $prenom, $email) {
        $stmt = $this->db->prepare("UPDATE utilisateur SET Nom = ?, Prenom = ?, Email = ? WHERE ID_utilisateur = ?");
        return $stmt->execute([$nom, $prenom, $email, $ID_utilisateur]);
    }
}
?>

