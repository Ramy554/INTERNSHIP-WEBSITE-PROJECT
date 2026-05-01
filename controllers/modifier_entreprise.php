<?php
require_once __DIR__ . '/../models/modifier_entreprise.php';
require_once __DIR__ . '/../config/config.php';

$entrepriseModel = new EntrepriseModel($pdo);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    header('Content-Type: application/json');

    $id = $_POST["id_entreprise"] ?? "";
    $nom = $_POST["nom"] ?? "";
    $description = $_POST["description"] ?? "";
    $email = $_POST["email"] ?? "";
    $telephone = $_POST["telephone"] ?? "";
    $adresse = $_POST["adresse"] ?? "";

    $result = $entrepriseModel->modifierEntreprise($id, $nom, $description, $email, $telephone, $adresse);
    echo json_encode($result);
}
?>
