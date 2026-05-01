<?php
header("Content-Type: application/json");
require_once __DIR__ . '/../models/modifier_offre.php';
require_once __DIR__ . '/../config/config.php';

$offreModel = new OffreModel($pdo);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Vérification des données envoyées
    if (!isset($_POST["ID_Offre"], $_POST["Titre"], $_POST["Description"], $_POST["competences"], $_POST["remuneration"], $_POST["Date_debut"], $_POST["Date_fin"], $_POST["entreprise"])) {
        echo json_encode(["success" => false, "message" => "Données incomplètes"]);
        exit;
    }

    $result = $offreModel->modifierOffre(
        $_POST["ID_Offre"],
        $_POST["Titre"],
        $_POST["Description"],
        $_POST["competences"],
        $_POST["remuneration"],
        $_POST["Date_debut"],
        $_POST["Date_fin"],
        $_POST["entreprise"]
    );

    echo json_encode($result);
}
?>


