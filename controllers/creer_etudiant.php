<?php
header('Content-Type: application/json');
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../models/creer_etudiant.php';

$response = [];

try {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nom = $_POST['nom'] ?? '';
        $prenom = $_POST['prenom'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'etudiant';

        if (empty($nom) || empty($prenom) || empty($email) || empty($password)) {
            throw new Exception("Tous les champs sont requis.");
        }

        $utilisateur = new Utilisateur();

        if ($utilisateur->verifierEmailExistant($email)) {
            throw new Exception("L'email est déjà utilisé.");
        }

        if ($utilisateur->creerUtilisateur($nom, $prenom, $email, $password, $role)) {
            $response['status'] = "success";
            $response['message'] = "Compte créé avec succès.";
        } else {
            throw new Exception("Erreur lors de la création du compte.");
        }
    } else {
        throw new Exception("Méthode non autorisée.");
    }
} catch (Exception $e) {
    $response['status'] = "error";
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
exit;
?>

