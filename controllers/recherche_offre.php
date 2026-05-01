<?php
require_once __DIR__ . '/../models/recherche_offre.php';
require_once __DIR__ . '/../controllers/OffreStageController.php';
require_once __DIR__ . '/../config/config.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=localhost;dbname=gestion_stages;charset=utf8", "root", "", [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    echo json_encode(["error" => "Erreur de connexion à la base de données: " . $e->getMessage()]);
    exit;
}

$controller = new OffreStageController($pdo);

// 🔥 Récupérer les filtres et la pagination
$filters = [
    'entreprise' => isset($_GET['entreprise']) && $_GET['entreprise'] !== '' ? $_GET['entreprise'] : null,
];

$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$limit = 5; // Nombre d'offres par page

$result = $controller->rechercher($filters, $page, $limit);

// 🔥 Vérifier si on a une erreur
if (isset($result["error"])) {
    echo json_encode(["error" => $result["error"]]);
    exit;
}

echo json_encode([
    "success" => true,
    "data" => $result["offres"],
    "pagination" => [
        "total" => $result["total"],
        "page" => $page,
        "limit" => $limit
    ]
]);
exit;
?>
