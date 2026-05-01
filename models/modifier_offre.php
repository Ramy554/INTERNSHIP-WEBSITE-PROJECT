<?php
require_once __DIR__ . '/../config/config.php';

class OffreModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function modifierOffre($ID_Offre, $Titre, $Description, $competences, $remuneration, $Date_debut, $Date_fin, $Nom_entreprise) {
        try {
            // Vérification que l'entreprise existe
            $sql = "SELECT ID_entreprise FROM entreprise WHERE Nom = :nom";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(":nom", $Nom_entreprise, PDO::PARAM_STR);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$row) {
                return ["success" => false, "message" => "Entreprise non trouvée !"];
            }

            $ID_entreprise = $row["ID_entreprise"];

            // Mise à jour de l'offre
            $sqlUpdate = "UPDATE offre_de_stage SET 
                Titre = :titre, 
                Description = :description, 
                competences = :competences, 
                remuneration = :remuneration, 
                Date_debut = :date_debut, 
                Date_fin = :date_fin, 
                ID_entreprise = :id_entreprise
                WHERE ID_Offre = :id_offre";

            $stmtUpdate = $this->pdo->prepare($sqlUpdate);
            $stmtUpdate->bindParam(":titre", $Titre, PDO::PARAM_STR);
            $stmtUpdate->bindParam(":description", $Description, PDO::PARAM_STR);
            $stmtUpdate->bindParam(":competences", $competences, PDO::PARAM_STR);
            $stmtUpdate->bindParam(":remuneration", $remuneration, PDO::PARAM_INT);
            $stmtUpdate->bindParam(":date_debut", $Date_debut, PDO::PARAM_STR);
            $stmtUpdate->bindParam(":date_fin", $Date_fin, PDO::PARAM_STR);
            $stmtUpdate->bindParam(":id_entreprise", $ID_entreprise, PDO::PARAM_INT);
            $stmtUpdate->bindParam(":id_offre", $ID_Offre, PDO::PARAM_INT);

            if ($stmtUpdate->execute()) {
                return ["success" => true, "message" => "Offre modifiée avec succès !"];
            } else {
                return ["success" => false, "message" => "Erreur lors de la modification !"];
            }
        } catch (PDOException $e) {
            return ["success" => false, "message" => "Erreur : " . $e->getMessage()];
        }
    }
}
?>
