<?php
require_once '../config/config.php'; // Inclusion du fichier de configuration
require_once '../models/Entreprise.php';
class Entreprise {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function ajouterEntreprise($nom, $description, $adresse, $telephone, $domaine, $email) {
        $sql = "INSERT INTO entreprise (Nom, Description, Adresse, Telephone, domaine, Email)
                VALUES (:nom, :description, :adresse, :telephone, :domaine, :email)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':nom' => $nom,
            ':description' => $description,
            ':adresse' => $adresse,
            ':telephone' => $telephone,
            ':domaine' => $domaine,
            ':email' => $email
        ]);
    }
}
