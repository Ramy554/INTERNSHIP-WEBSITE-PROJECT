<?php
session_start();
require_once('../../config/permissions.php');


// Vérifier si l'utilisateur est connecté et a un rôle
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    die("Accès refusé.");
}

// Récupérer le rôle et ses permissions
$role = $_SESSION['role'];
$permissionsForRole = $permissions[$role] ?? [];
?>

<nav>
    <ul>
        <li><a href="dashboard.php">Accueil</a></li>
        <?php foreach ($permissionsForRole as $categorie => $actions): ?>
            <li class="dropdown">
                <a href="#"><?= htmlspecialchars($categorie) ?></a>
                <ul class="dropdown-content">
                    <?php foreach ($actions as $fonction => $lien): ?>
                        <li><a href="<?= htmlspecialchars($lien) ?>"><?= htmlspecialchars($fonction) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </li>
        <?php endforeach; ?>
        <li><a href="logout.php">Déconnexion</a></li>
    </ul>
</nav>
