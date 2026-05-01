<?php
// === FICHIER : controllers/StatistiquesController.php ===
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/StatistiquesModel.php';


class StatistiquesController {
    private $model;

    public function __construct() {
        $this->model = new StatistiquesModel();
    }

    public function getAllStats() {
        $data = [
            'competences' => $this->model->getRepartitionParCompetence(),
            'durees' => $this->model->getRepartitionParDuree(),
            'top_wishlist' => $this->model->getTopWishlist(),
        ];
        header('Content-Type: application/json');
        echo json_encode($data);
    }
}
?>
