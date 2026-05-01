<?php
require_once __DIR__ . '/../config/config.php';

class EntrepriseModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function rechercherParDomaine($domaine, $limit, $offset) {
        try {
            $sql = "SELECT e.ID_entreprise, e.Nom, e.Description, e.Email, e.Telephone,
                    (SELECT COUNT(DISTINCT c.ID_utilisateur) 
                     FROM candidature c 
                     JOIN offre_de_stage o ON c.ID_Offre = o.ID_Offre
                     WHERE o.ID_entreprise = e.ID_entreprise) AS nb_postulants,
                    COALESCE((SELECT AVG(ev.Note) 
                              FROM evaluation ev 
                              WHERE ev.ID_entreprise = e.ID_entreprise), 0) AS moyenne_eval
                    FROM entreprise e
                    WHERE e.domaine LIKE :domaine
                    LIMIT :limit OFFSET :offset";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':domaine', "%$domaine%", PDO::PARAM_STR);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die(json_encode(['success' => false, 'error' => 'Erreur SQL: ' . $e->getMessage()]));
        }
    }

    public function countEntreprises($domaine) {
        try {
            $sql = "SELECT COUNT(*) FROM entreprise WHERE domaine LIKE :domaine";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['domaine' => "%$domaine%"]);
            return $stmt->fetchColumn();
        } catch (PDOException $e) {
            die(json_encode(['success' => false, 'error' => 'Erreur SQL: ' . $e->getMessage()]));
        }
    }
}
?>
