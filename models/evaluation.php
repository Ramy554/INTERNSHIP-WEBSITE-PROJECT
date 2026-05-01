<?php
require_once __DIR__ . '/../config/config.php';

class Evaluation {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function ajouterEvaluation($email, $entreprise, $note, $commentaire) {
        try {
            // Vérifier si la connexion PDO est bien définie
            if (!$this->pdo) {
                return "pdo_not_defined";
            }

            // Récupérer l'ID utilisateur
            $stmt = $this->pdo->prepare("SELECT ID_utilisateur FROM utilisateur WHERE Email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$user) return "user_not_found";

            // Récupérer l'ID entreprise
            $stmt = $this->pdo->prepare("SELECT ID_entreprise FROM entreprise WHERE Nom = ?");
            $stmt->execute([$entreprise]);
            $ent = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$ent) return "entreprise_not_found";

            // Insérer l'évaluation
            $stmt = $this->pdo->prepare("INSERT INTO evaluation (ID_utilisateur, ID_entreprise, Note, Commentaire, Date_evaluation) VALUES (?, ?, ?, ?, NOW())");
            if ($stmt->execute([$user['ID_utilisateur'], $ent['ID_entreprise'], $note, $commentaire])) {
                return "success";
            }
            return "error";
        } catch (Exception $e) {
            error_log("Erreur PDO : " . $e->getMessage());
            return "pdo_exception";
        }
    }
}
?>


