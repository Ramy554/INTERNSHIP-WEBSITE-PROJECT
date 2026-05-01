<?php
require_once __DIR__ . '/../models/supprimer_pilote.php';

class PiloteController {
    private $piloteModel;

    public function __construct($pdo) {
        $this->piloteModel = new Pilote($pdo);
    }

    public function supprimerPilote() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = $_POST['nom'] ?? '';
            $prenom = $_POST['prenom'] ?? '';

            if (!empty($nom) && !empty($prenom)) {
                $success = $this->piloteModel->supprimerPilote($nom, $prenom);
                echo json_encode(["success" => $success, "message" => $success ? "Pilote supprimé avec succès." : "Échec de la suppression."]);
            } else {
                echo json_encode(["success" => false, "message" => "Nom et prénom requis."]);
            }
        }
    }
}

// Exécution du contrôleur
$controller = new PiloteController($pdo);
$controller->supprimerPilote();
?>
