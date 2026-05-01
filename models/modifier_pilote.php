<?php
require_once __DIR__ . '/../config/config.php';

class Pilote {
    private $conn;

    public function __construct($pdo) {
        $this->conn = $pdo;
    }

    public function getPilote($email) {
        $query = "SELECT * FROM utilisateur WHERE Email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(["email" => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updatePilote($nom, $prenom, $email) {
        $query = "UPDATE utilisateur SET Nom = :nom, Prenom = :prenom WHERE Email = :email";
        $stmt = $this->conn->prepare($query);
        if ($stmt->execute(["nom" => $nom, "prenom" => $prenom, "email" => $email])) {
            return ["status" => "success", "message" => "Compte mis à jour avec succès"];
        } else {
            return ["status" => "error", "message" => "Erreur lors de la mise à jour"];
        }
    }
}
?>
