<?php
require_once __DIR__ . '/../config/config.php';

class EntrepriseModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function modifierEntreprise($id, $nom, $description, $email, $telephone, $adresse) {
        try {
            $sql = "UPDATE entreprise SET 
                        Nom = :nom,
                        Description = :description,
                        Email = :email,
                        Telephone = :telephone,
                        Adresse = :adresse
                    WHERE ID_entreprise = :id";

            $stmt = $this->pdo->prepare($sql);

            $stmt->bindParam(':nom', $nom);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':telephone', $telephone);
            $stmt->bindParam(':adresse', $adresse);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            if ($stmt->execute()) {
                return ["status" => "success", "message" => "Entreprise modifiée avec succès !"];
            } else {
                return ["status" => "error", "message" => "Erreur lors de la modification."];
            }
        } catch (PDOException $e) {
            return ["status" => "error", "message" => "Erreur SQL : " . $e->getMessage()];
        }
    }
}

