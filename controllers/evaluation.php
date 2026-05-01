<?php
require_once '../config/config.php'; // Assure-toi que ce fichier est bien inclus
require_once __DIR__ . '/../models/evaluation.php';

header("Content-Type: application/json"); // Indique que la réponse est du JSON

// Activer les erreurs PHP pour le débogage
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);


// Vérification que la connexion PDO est bien établie
if (!isset($pdo)) {
    error_log("Erreur : La connexion PDO n'est pas définie dans config.php");
    echo json_encode(["status" => "pdo_not_defined", "message" => "Connexion à la base de données non disponible."]);
    exit;
}

// Vérification de la requête POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Vérification et récupération des données POST
    $email = $_POST["email"] ?? null;
    $entreprise = $_POST["entreprise"] ?? null;
    $note = isset($_POST["note"]) ? intval($_POST["note"]) : null;
    $commentaire = $_POST["commentaire"] ?? null;

    // Vérifier que toutes les données nécessaires sont présentes et valides
    if (!$email || !$entreprise || is_null($note) || !$commentaire || $note < 1 || $note > 5) {
        echo json_encode(["status" => "invalid_data", "message" => "Données invalides ou manquantes."]);
        exit;
    }

    // Vérifier si la classe Evaluation existe
    if (!class_exists('Evaluation')) {
        echo json_encode(["status" => "evaluation_class_not_found", "message" => "Classe Evaluation introuvable."]);
        exit;
    }

    try {
        // Création de l'objet Evaluation
        $evaluationModel = new Evaluation($pdo);
        $result = $evaluationModel->ajouterEvaluation($email, $entreprise, $note, $commentaire);

        echo json_encode(["status" => "success", "message" => $result]);
    } catch (PDOException $e) {
        error_log("Erreur PDO dans evaluation.php : " . $e->getMessage());
        echo json_encode(["status" => "pdo_exception", "message" => "Erreur interne du serveur (PDO)."]);
    }
}
?>

