<?php
require_once __DIR__ . '/../config/config.php';

class Etudiant {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Récupérer tous les étudiants
    public function getAllEtudiants() {
        $sql = "SELECT u.ID_utilisateur, u.Nom, u.Prenom, u.Email, 
                GROUP_CONCAT(c.Nom_competence SEPARATOR ', ') AS competences
                FROM utilisateur u
                LEFT JOIN competence c ON u.ID_utilisateur = c.ID_utilisateur
                WHERE u.Role = 'etudiant'
                GROUP BY u.ID_utilisateur";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Rechercher un étudiant
    public function rechercherEtudiants($critere) {
        $sql = "SELECT u.ID_utilisateur, u.Nom, u.Prenom, u.Email, 
                GROUP_CONCAT(c.Nom_competence SEPARATOR ', ') AS competences
                FROM utilisateur u
                LEFT JOIN competence c ON u.ID_utilisateur = c.ID_utilisateur
                WHERE u.Role = 'etudiant' 
                AND (u.Nom LIKE :critere OR u.Prenom LIKE :critere OR u.Email LIKE :critere)
                GROUP BY u.ID_utilisateur";
        
        $stmt = $this->pdo->prepare($sql);
        $searchTerm = "%" . $critere . "%";
        $stmt->bindParam(':critere', $searchTerm, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
