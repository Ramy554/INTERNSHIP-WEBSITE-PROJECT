<?php
require_once __DIR__ . '/../models/recherche_offre.php';

class OffreStageController {
    private $model;

    public function __construct($pdo) {
        $this->model = new OffreStageModel($pdo);
    }

    public function rechercher($filters, $page = 1, $limit = 5) {
        return $this->model->rechercherOffres($filters, $page, $limit);
    }
}
?>

