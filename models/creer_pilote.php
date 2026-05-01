<?php
require_once __DIR__ . '/../config/config.php';

class Pilote {
    private $conn;

    public function __construct($pdo) {
        $this->conn = $pdo;
    }

    public function register($nom, $prenom, $email, $password) {
        if (empty($nom) || empty($prenom) || empty($email) || empty($password)) {
            return ["status" => "error", "message" => "Tous les champs sont obligatoires"];
        }

        // Vérifier si l'email existe déjà
        $checkQuery = "SELECT * FROM utilisateur WHERE Email = :email";
        $stmt = $this->conn->prepare($checkQuery);
        $stmt->execute(["email" => $email]);

        if ($stmt->rowCount() > 0) {
            return ["status" => "error", "message" => "Email déjà utilisé"];
        }

        // Hachage du mot de passe
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        // Insérer l'utilisateur
        $query = "INSERT INTO utilisateur (Nom, Prenom, Email, Password, Role) 
                  VALUES (:nom, :prenom, :email, :password, 'Pilote')";
        $stmt = $this->conn->prepare($query);

        if ($stmt->execute([
            "nom" => $nom,
            "prenom" => $prenom,
            "email" => $email,
            "password" => $hashed_password
        ])) {
            return ["status" => "success", "message" => "Compte créé avec succès"];
        } else {
            return ["status" => "error", "message" => "Erreur lors de l'inscription"];
        }
    }
}
?>
