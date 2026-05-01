<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../models/recherche_pilote.php';

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"])) {
    $pilote = new Pilote();
    $action = $_POST["action"];

    try {
        if ($action === "rechercher") {
            if (!isset($_POST["nom"], $_POST["prenom"])) {
                throw new Exception("Données incomplètes.");
            }

            $result = $pilote->rechercherPilote($_POST["nom"], $_POST["prenom"]);
            if ($result) {
                echo json_encode(["status" => "success", "data" => $result]);
            } else {
                throw new Exception("Pilote non trouvé.");
            }
        } else {
            throw new Exception("Action inconnue.");
        }
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
}
?>
