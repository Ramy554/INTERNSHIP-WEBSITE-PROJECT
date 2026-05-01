<?php
header("Content-Type: application/json");
require_once __DIR__ . '/../models/delete_offre.php';

$entrepriseManager = new Entreprise($pdo);

// Récupérer les données envoyées en JSON
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data["entreprise"]) || empty($data["entreprise"])) {
    echo json_encode(["message" => "Veuillez entrer un nom d'entreprise valide."]);
    exit;
}

$nomEntreprise = trim($data["entreprise"]);

// Vérifier si l'entreprise existe
$entreprise = $entrepriseManager->getEntrepriseId($nomEntreprise);
if (!$entreprise) {
    echo json_encode(["message" => "Entreprise non trouvée."]);
    exit;
}

$idEntreprise = $entreprise["ID_entreprise"];

// Supprimer les offres
if ($entrepriseManager->supprimerOffresParEntreprise($idEntreprise)) {
    echo json_encode(["message" => "Toutes les offres de l'entreprise '$nomEntreprise' ont été supprimées."]);
} else {
    echo json_encode(["message" => "Échec de la suppression des offres."]);
}
?>
