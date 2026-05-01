<?php
class creer_offre {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function ajouterOffre($titre, $description, $competences, $remuneration, $date_debut, $date_fin, $entreprise) {
        try {
            $stmt = $this->pdo->prepare("SELECT ID_entreprise FROM entreprise WHERE Nom = ?");
            $stmt->execute([$entreprise]);
            $entrepriseData = $stmt->fetch();

            if (!$entrepriseData) {
                return ["success" => false, "message" => "Entreprise non trouvée."];
            }

            $ID_entreprise = $entrepriseData["ID_entreprise"];

            $stmt = $this->pdo->prepare("INSERT INTO offre_de_stage (Titre, Description, competences, remuneration, Date_debut, Date_fin, ID_entreprise) 
                                         VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$titre, $description, $competences, $remuneration, $date_debut, $date_fin, $ID_entreprise]);

            return ["success" => true, "message" => "Offre ajoutée avec succès !"];
        } catch (PDOException $e) {
            return ["success" => false, "message" => "Erreur : " . $e->getMessage()];
        }
    }
}
?>
