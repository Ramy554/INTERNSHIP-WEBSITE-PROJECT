<?php
require_once '../models/Entreprise.php';
require_once '../config/config.php'; // Assure-toi que ça contient bien $pdo

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = $_POST['nom'] ?? '';
    $description = $_POST['description'] ?? '';
    $adresse = $_POST['adresse'] ?? '';
    $telephone = $_POST['telephone'] ?? '';
    $domaine = $_POST['domaine'] ?? '';
    $email = $_POST['email'] ?? '';

    if (empty($nom) || empty($description) || empty($adresse) || empty($telephone) || empty($domaine) || empty($email)) {
        echo json_encode(["status" => "error", "message" => "Tous les champs sont obligatoires."]);
        exit;
    }

    $entreprise = new Entreprise($pdo);
    $success = $entreprise->ajouterEntreprise($nom, $description, $adresse, $telephone, $domaine, $email);

    if ($success) {
        echo json_encode(["status" => "success", "message" => "Entreprise ajoutée avec succès."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Erreur lors de l'ajout de l'entreprise."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Méthode non autorisée."]);
}
?>

