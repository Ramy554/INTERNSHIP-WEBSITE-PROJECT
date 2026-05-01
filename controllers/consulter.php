<?php
require_once "../config/config.php";
require_once '../models/consulter.php';

if (isset($_GET['id'])) {
    $idEtudiant = intval($_GET['id']);
    $etudiantModel = new Etudiant($pdo);
    $etudiant = $etudiantModel->getEtudiantById($idEtudiant);

    if ($etudiant) {
        echo json_encode($etudiant);
    } else {
        echo json_encode(["error" => "Aucun étudiant trouvé."]);
    }
}
?>
