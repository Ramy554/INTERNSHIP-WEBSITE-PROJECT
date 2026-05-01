<?php
require_once __DIR__ . '/../config/config.php';

class Entreprise {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function supprimerParNom($nom) {
        // Vérifier si l'entreprise existe
        $checkSql = "SELECT ID_entreprise FROM entreprise WHERE Nom = :nom";
        $checkStmt = $this->pdo->prepare($checkSql);
        $checkStmt->execute(['nom' => $nom]);
        $entreprise = $checkStmt->fetch(PDO::FETCH_ASSOC);

        if (!$entreprise) {
            return ["status" => "error", "message" => "Entreprise non trouvée."];
        }

        // Supprimer l'entreprise
        $sql = "DELETE FROM entreprise WHERE Nom = :nom";
        $stmt = $this->pdo->prepare($sql);

        if ($stmt->execute(['nom' => $nom])) {
            return ["status" => "success", "message" => "Entreprise supprimée avec succès."];
        } else {
            return ["status" => "error", "message" => "Erreur lors de la suppression."];
        }
    }
}
?>
