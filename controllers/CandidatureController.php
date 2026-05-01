<?php
require_once __DIR__ . '/../models/CandidatureModel.php';

class CandidatureController {
    private $model;

    public function __construct($pdo) {
        $this->model = new CandidatureModel($pdo);
    }

    public function postuler() {
        session_start();
        if (!isset($_SESSION['ID_utilisateur'])) {
            echo json_encode(["message" => "Erreur : Vous devez être connecté pour postuler."]);
            exit();
        }

        $ID_utilisateur = $_SESSION['ID_utilisateur'];
        $ID_Offre = $_POST['ID_Offre'];
        $Lettre_Motivation = $_POST['Lettre_Motivation'];
        $upload_dir = __DIR__ . "/../uploads/";

        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        $cv_name = basename($_FILES["CV"]["name"]);
        $cv_path = $upload_dir . $cv_name;

        if (move_uploaded_file($_FILES["CV"]["tmp_name"], $cv_path)) {
            $success = $this->model->postuler($ID_utilisateur, $ID_Offre, $Lettre_Motivation, $cv_name);
            echo json_encode(["message" => $success ? "Candidature envoyée avec succès !" : "Erreur lors de l'envoi de la candidature."]);
        } else {
            echo json_encode(["message" => "Erreur lors du téléversement du CV."]);
        }
    }
}

// Exécuter si appelé directement par AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new CandidatureController($pdo);
    $controller->postuler();
}
?>
