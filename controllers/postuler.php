<?php
require_once __DIR__ . '/../models/postuler.php';

class OffreController {
    private $model;

    public function __construct($pdo) {
        $this->model = new OffreModel($pdo);
    }

    public function afficherOffres() {
        $offres = $this->model->getAllOffres();
        echo json_encode($offres);
    }
}

// Exécuter si appelé directement par AJAX
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $controller = new OffreController($pdo);
    $controller->afficherOffres();
}
?>
