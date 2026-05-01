<?php
require_once '../config/config.php';

class Utilisateur {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function creerUtilisateur($nom, $prenom, $email, $password, $role = "etudiant") {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $sql = "INSERT INTO utilisateur (Nom, Prenom, Email, password, Role) 
                VALUES (:nom, :prenom, :email, :password, :role)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':prenom', $prenom);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':role', $role);
        return $stmt->execute();
    }

    public function verifierEmailExistant($email) {
        $sql = "SELECT id_utilisateur FROM utilisateur WHERE Email = :email";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }
}
?>
