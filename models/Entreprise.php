<?php
class Entreprise {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo; // Stocke la connexion PDO
    }

    public function ajouterEntreprise($nom, $description, $adresse, $telephone, $domaine, $email) {
        try {
            $query = $this->pdo->prepare("INSERT INTO entreprise (nom, description, adresse, telephone, domaine, email) VALUES (?, ?, ?, ?, ?, ?)");
            return $query->execute([$nom, $description, $adresse, $telephone, $domaine, $email]);
        } catch (PDOException $e) {
            error_log("Erreur SQL : " . $e->getMessage());
            return false;
        }
    }
}
?>


