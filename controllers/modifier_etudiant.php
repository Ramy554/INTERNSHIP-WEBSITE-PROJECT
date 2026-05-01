<?php
require_once "../config/config.php";
require_once "../models/modifier_etudiant.php";

header('Content-Type: application/json');
$response = [];

try {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        throw new Exception("Méthode non autorisée.");
    }

    if (!isset($_POST["ID_utilisateur"], $_POST["nom"], $_POST["prenom"], $_POST["email"])) {
        throw new Exception("Données incomplètes.");
    }

    $ID_utilisateur = $_POST["ID_utilisateur"];
    $nom = trim($_POST["nom"]);
    $prenom = trim($_POST["prenom"]);
    $email = trim($_POST["email"]);

    if (empty($nom) || empty($prenom) || empty($email)) {
        throw new Exception("Tous les champs sont obligatoires.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Email invalide.");
    }

    $etudiantModel = new EtudiantModel($pdo);
    $result = $etudiantModel->updateEtudiant($ID_utilisateur, $nom, $prenom, $email);

    if ($result) {
        $response["status"] = "success";
        $response["message"] = "Modification réussie.";
    } else {
        throw new Exception("Erreur lors de la modification.");
    }
} catch (Exception $e) {
    $response["status"] = "error";
    $response["message"] = $e->getMessage();
}

echo json_encode($response);
exit;
?>

