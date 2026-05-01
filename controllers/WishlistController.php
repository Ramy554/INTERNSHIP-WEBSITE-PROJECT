<?php
require_once __DIR__ . '/../config/config.php';

session_start();

$id_utilisateur = 1; // À modifier selon l'utilisateur connecté

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"], $_POST["id_offre"])) {
    $id_offre = (int) $_POST["id_offre"];
    $action = $_POST["action"];

    try {
        if ($action === "add") {
            $sql = "INSERT INTO wishlist (ID_utilisateur, ID_Offre) VALUES (:id_utilisateur, :id_offre)";
        } elseif ($action === "remove") {
            $sql = "DELETE FROM wishlist WHERE ID_utilisateur = :id_utilisateur AND ID_Offre = :id_offre";
        } else {
            throw new Exception("Action non valide");
        }

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":id_utilisateur", $id_utilisateur, PDO::PARAM_INT);
        $stmt->bindParam(":id_offre", $id_offre, PDO::PARAM_INT);
        $stmt->execute();

        echo "Succès";
    } catch (Exception $e) {
        echo "Erreur : " . $e->getMessage();
    }
}
?>
