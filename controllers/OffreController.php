<?php
require_once __DIR__ . '/../models/postuler.php';

$offreModel = new OffreModel();
$offres = $offreModel->getOffres();

header('Content-Type: application/json');
echo json_encode($offres);
?>
