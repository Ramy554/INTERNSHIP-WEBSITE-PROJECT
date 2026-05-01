<?php
require_once __DIR__ . '/../models/delete_entreprise.php';

class EntrepriseController {
    private $entrepriseModel;

    public function __construct($pdo) {
        $this->entrepriseModel = new Entreprise($pdo);
    }

    public function supprimerEntreprise() {
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["nom"])) {
            $nom = trim($_POST["nom"]);
            if (empty($nom)) {
                echo json_encode(["status" => "error", "message" => "Veuillez entrer un nom d'entreprise."]);
                return;
            }

            $result = $this->entrepriseModel->supprimerParNom($nom);
            echo json_encode($result);
        } else {
            echo json_encode(["status" => "error", "message" => "Requête invalide."]);
        }
    }
}

// Exécuter la suppression si appelé directement via AJAX
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require_once __DIR__ . '/../config/config.php';
    $controller = new EntrepriseController($pdo);
    $controller->supprimerEntreprise();
}
?>
