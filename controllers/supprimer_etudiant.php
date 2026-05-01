<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../models/supprimer_etudiant.php';

$response = [];

try {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        throw new Exception("Méthode non autorisée.");
    }

    if (!isset($_POST["nom"], $_POST["prenom"])) {
        throw new Exception("Données incomplètes.");
    }

    $nom = trim($_POST["nom"]);
    $prenom = trim($_POST["prenom"]);

    if (empty($nom) || empty($prenom)) {
        throw new Exception("Tous les champs sont obligatoires.");
    }

    $etudiantModel = new EtudiantModel();
    $result = $etudiantModel->deleteEtudiant($nom, $prenom);

    if ($result) {
        $response["status"] = "success";
        $response["message"] = "Étudiant supprimé avec succès.";
    } else {
        throw new Exception("Erreur lors de la suppression.");
    }
} catch (Exception $e) {
    $response["status"] = "error";
    $response["message"] = $e->getMessage();
}

echo json_encode($response);
exit;
?>
