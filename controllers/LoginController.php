<?php
session_start();
require_once '../config/config.php';
require_once '../models/UtilisateurModel.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['email']) || empty($_POST['email']) || !isset($_POST['password']) || empty($_POST['password'])) {
        die("⚠️ Erreur : Veuillez remplir tous les champs.");
    }

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    try {
        $userModel = new UtilisateurModel($pdo);
    } catch (Exception $e) {
        die("Erreur de connexion à la base de données : " . $e->getMessage());
    }

    $user = $userModel->getUserByEmail($email);

    if (!$user) {
        die("❌ Erreur : Aucun utilisateur trouvé avec cet email.");
    }

    if (!isset($user['Password']) || empty($user['Password'])) {
        die("⚠️ Erreur : Aucun mot de passe trouvé pour cet utilisateur !");
    }

    if (password_verify($password, $user['Password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['ID_utilisateur'];
        $_SESSION['email'] = $user['Email'];
        $_SESSION['role'] = ucfirst(strtolower($user['Role']));

        // ✅ Ajouter des cookies après la connexion réussie
        setcookie("user_id", $user['ID_utilisateur'], time() + 3600, "/");  // Expire après 1h
        setcookie("email", $user['Email'], time() + 3600, "/"); // Expire après 1h
        setcookie("role", ucfirst(strtolower($user['Role'])), time() + 3600, "/"); // Expire après 1h

        header("Location: ../views/dashboard.php");
        exit();
    } else {
        die("❌ Identifiants incorrects.");
    }
}
?>
