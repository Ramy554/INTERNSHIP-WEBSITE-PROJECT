<?php
require_once __DIR__ . '/../models/recherche_etudiant.php';
require_once __DIR__ . '/../config/config.php';

class EtudiantController {
    private $model;

    public function __construct($pdo) {
        $this->model = new Etudiant($pdo);
    }

    public function rechercher() {
        $critere = isset($_GET['search']) ? $_GET['search'] : "";
        $etudiants = $this->model->rechercherEtudiants($critere);
        $this->afficherResultats($etudiants);
    }

    public function afficherTous() {
        $etudiants = $this->model->getAllEtudiants();
        $this->afficherResultats($etudiants);
    }

    private function afficherResultats($etudiants) {
        if (empty($etudiants)) {
            echo "<tr><td colspan='4'>Aucun résultat trouvé</td></tr>";
        } else {
            foreach ($etudiants as $etudiant) {
                echo "<tr>
                        <td>{$etudiant['Nom']}</td>
                        <td>{$etudiant['Prenom']}</td>
                        <td>{$etudiant['Email']}</td>
                        <td>{$etudiant['competences']}</td>
                      </tr>";
            }
        }
    }
}

// Instanciation du contrôleur
$controller = new EtudiantController($pdo);

// Vérifier si une recherche est effectuée
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $controller->rechercher();
} else {
    $controller->afficherTous();
}
?>
