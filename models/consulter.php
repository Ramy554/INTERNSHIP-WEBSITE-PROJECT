<?php
class Etudiant {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getEtudiantById($id) {
        $sql = "SELECT Nom, Prenom, Email FROM utilisateur WHERE ID_utilisateur = :id AND Role = 'Etudiant'";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
