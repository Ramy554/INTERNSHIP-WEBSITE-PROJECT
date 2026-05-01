<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/rechercher_entreprise.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

class EntrepriseController {
    private $model;

    public function __construct($pdo) {
        $this->model = new EntrepriseModel($pdo);
    }

    public function rechercherEntreprise() {
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["domaine"])) {
            $domaine = trim($_POST["domaine"]);
            $limit = isset($_POST["limit"]) ? (int)$_POST["limit"] : 5;
            $page = isset($_POST["page"]) ? (int)$_POST["page"] : 1;
            $offset = ($page - 1) * $limit;

            try {
                $result = $this->model->rechercherParDomaine($domaine, $limit, $offset);
                $total = $this->model->countEntreprises($domaine);

                echo json_encode([
                    'success' => true,
                    'data' => $result,
                    'totalPages' => ceil($total / $limit),
                    'currentPage' => $page
                ]);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            }

            exit;
        } else {
            echo json_encode(['success' => false, 'error' => 'Requête invalide']);
            exit;
        }
    }
}

// Vérification de la connexion PDO
if (isset($pdo)) {
    $controller = new EntrepriseController($pdo);
    $controller->rechercherEntreprise();
} else {
    echo json_encode(['success' => false, 'error' => 'Erreur de connexion à la base de données']);
}
?>
