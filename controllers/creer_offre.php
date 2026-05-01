<?php
require_once "../models/creer_offre.php";
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titre = $_POST['titre'] ?? '';
    $description = $_POST['description'] ?? '';
    $competences = $_POST['competences'] ?? '';
    $remuneration = $_POST['remuneration'] ?? '';
    $date_debut = $_POST['date_debut'] ?? '';
    $date_fin = $_POST['date_fin'] ?? '';
    $entreprise = $_POST['entreprise'] ?? '';

    if (empty($titre) || empty($description) || empty($competences) || empty($remuneration) || empty($date_debut) || empty($date_fin) || empty($entreprise)) {
        echo json_encode(["success" => false, "message" => "Tous les champs sont obligatoires."]);
        exit;
    }

    try {
        $pdo = new PDO("mysql:host=localhost;dbname=gestion_stages;charset=utf8", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $offreModel = new creer_offre($pdo);
        $response = $offreModel->ajouterOffre($titre, $description, $competences, $remuneration, $date_debut, $date_fin, $entreprise);

        echo json_encode($response);
    } catch (PDOException $e) {
        echo json_encode(["success" => false, "message" => "Erreur de connexion à la base de données."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Méthode invalide."]);
}
?>
