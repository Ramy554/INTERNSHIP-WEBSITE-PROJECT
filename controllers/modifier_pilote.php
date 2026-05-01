<?php
require_once __DIR__ . '/../models/modifier_pilote.php';

$pilote = new Pilote($pdo);

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["email"])) {
    $email = $_GET["email"];
    $data = $pilote->getPilote($email);
    echo json_encode(["status" => $data ? "success" : "error", "data" => $data ?: "Pilote non trouvé"]);
} elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST["nom"] ?? "";
    $prenom = $_POST["prenom"] ?? "";
    $email = $_POST["email"] ?? "";

    if (empty($nom) || empty($prenom) || empty($email)) {
        echo json_encode(["status" => "error", "message" => "Tous les champs sont obligatoires"]);
        exit;
    }

    echo json_encode($pilote->updatePilote($nom, $prenom, $email));
} else {
    echo json_encode(["status" => "error", "message" => "Requête invalide"]);
}
?>
