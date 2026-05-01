<?php
session_start();
require_once "../config/config.php";
require_once "../models/UtilisateurModel.php";

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Récupérer les infos de l'utilisateur connecté
$userModel = new UtilisateurModel($pdo);
$user = $userModel->getUserRole($_SESSION['user_id']);

if (!$user || !isset($user['Role'])) {
    die("Utilisateur non trouvé ou rôle non défini.");
}

// Stocker le rôle dans la session
$_SESSION['role'] = ucfirst(strtolower($user['Role']));

// 🔥 GESTION DES COOKIES : créer les cookies si pas déjà présents
if (!isset($_COOKIE['user_id'])) {
    setcookie("user_id", $_SESSION['user_id'], time() + 3600, "/"); // 1h
}
if (!isset($_COOKIE['email']) && isset($_SESSION['email'])) {
    setcookie("email", $_SESSION['email'], time() + 3600, "/"); // 1h
}
if (!isset($_COOKIE['role'])) {
    setcookie("role", $_SESSION['role'], time() + 3600, "/"); // 1h
}

// Charger les permissions
require_once "../config/permissions.php";

// Vérifier si le rôle existe bien dans les permissions, sinon rôle par défaut
$role = $_SESSION['role'] ?? 'Etudiant';
$permissionsForRole = $permissions[$role] ?? [];

// Inclure la vue
require_once "../views/dashboard.php";
?>
