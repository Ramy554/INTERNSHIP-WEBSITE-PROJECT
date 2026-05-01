<?php
require_once __DIR__ . '/../config/config.php';

class OffreStageModel {
    private $conn;

    public function __construct($pdo) {
        $this->conn = $pdo;
    }

    public function rechercherOffres($filters, $page, $limit) {
        try {
            $offset = ($page - 1) * $limit; // Calcul de l'offset pour la pagination

            // 🔥 Construire la requête SQL avec les filtres
            $query = "SELECT o.*, e.Nom AS entreprise_nom 
                      FROM offre_de_stage o 
                      JOIN entreprise e ON o.ID_entreprise = e.ID_entreprise 
                      WHERE 1=1";

            $params = [];

            if (!empty($filters['entreprise'])) {
                $query .= " AND o.ID_entreprise = :entreprise";
                $params[':entreprise'] = $filters['entreprise'];
            }

            $query .= " LIMIT :limit OFFSET :offset"; // Ajout de la pagination

            $stmt = $this->conn->prepare($query);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

            if (!empty($filters['entreprise'])) {
                $stmt->bindValue(':entreprise', $filters['entreprise'], PDO::PARAM_INT);
            }

            $stmt->execute();
            $offres = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // 🔥 Récupérer le nombre total d'offres
            $countQuery = "SELECT COUNT(*) AS total FROM offre_de_stage WHERE 1=1";
            if (!empty($filters['entreprise'])) {
                $countQuery .= " AND ID_entreprise = :entreprise";
            }

            $countStmt = $this->conn->prepare($countQuery);
            if (!empty($filters['entreprise'])) {
                $countStmt->bindValue(':entreprise', $filters['entreprise'], PDO::PARAM_INT);
            }
            $countStmt->execute();
            $total = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];

            return [
                "offres" => $offres,
                "total" => $total
            ];

        } catch (PDOException $e) {
            return ["error" => "Erreur SQL: " . $e->getMessage()];
        }
    }
}
?>

