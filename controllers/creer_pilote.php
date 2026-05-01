<?php
require_once __DIR__ . '/../models/creer_pilote.php';

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $db = new Pilote($pdo);

    $nom = $_POST["nom"] ?? "";
    $prenom = $_POST["prenom"] ?? "";
    $email = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";

    echo json_encode($db->register($nom, $prenom, $email, $password));
} else {
    echo json_encode(["status" => "error", "message" => "Requête invalide"]);
}
?>
