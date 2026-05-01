<?php
require_once '../config/config.php';
require_once '../models/UtilisateurModel.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $userModel = new UtilisateurModel($pdo);
    $userExist = $userModel->getUserByEmail($email);

    if ($userExist) {
        echo "❌ Cet email est déjà utilisé.";
    } else {
        if ($userModel->createUser($nom, $prenom, $email, $password)) {
            echo "✅ Inscription réussie. Vous pouvez vous connecter.";
        } else {
            echo "❌ Erreur lors de l'inscription.";
        }
    }
}
?>
