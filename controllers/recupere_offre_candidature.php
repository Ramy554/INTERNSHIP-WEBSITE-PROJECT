<?php
require_once __DIR__ . '/../models/recupere_offre_candidature.php';

session_start();

if (!isset($_SESSION["user_id"])) {
    exit("❌ Utilisateur non connecté. Veuillez vous connecter.");
}

$user_id = $_SESSION["user_id"];
$titre = isset($_POST["titre"]) ? trim($_POST["titre"]) : "";

$offreModel = new OffreModel($pdo);
$offres = $offreModel->getOffres($user_id, $titre);

foreach ($offres as $row) {
    echo "<div>";
    echo "<h3>" . htmlspecialchars($row['offre']) . "</h3>";
    echo "<p><strong>Entreprise:</strong> " . htmlspecialchars($row['entreprise']) . "</p>";
    echo "<p><strong>Date de candidature:</strong> " . htmlspecialchars($row['Date_postule']) . "</p>";
    echo "<p><strong>Lettre de motivation:</strong> " . nl2br(htmlspecialchars($row['Lettre_Motivation'])) . "</p>";
    echo "<hr>";
    echo "</div>";
}

if (empty($offres)) {
    echo "<p>❌ Aucune offre trouvée.</p>";
}
?>
