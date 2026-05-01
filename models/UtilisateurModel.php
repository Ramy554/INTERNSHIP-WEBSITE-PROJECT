<?php
class UtilisateurModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Active les erreurs SQL
    }

    // ✅ Récupérer un utilisateur par email
    public function getUserByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT ID_utilisateur, Email, Role, Password FROM utilisateur WHERE Email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null; // Retourne null si aucun utilisateur trouvé
    }

    // ✅ Créer un utilisateur avec vérification
    public function createUser($nom, $prenom, $email, $password) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("⚠️ Email invalide !");
        }
        if (strlen($password) < 6) {
            throw new InvalidArgumentException("⚠️ Le mot de passe doit contenir au moins 6 caractères !");
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->pdo->prepare("
            INSERT INTO utilisateur (Nom, Prenom, Email, Password, Role) 
            VALUES (?, ?, ?, ?, 'user')
        ");

        return $stmt->execute([$nom, $prenom, $email, $hashed_password]);
    }

    // ✅ Récupérer le rôle d'un utilisateur par son ID
    public function getUserRole($userId) {
        $stmt = $this->pdo->prepare("SELECT Role FROM utilisateur WHERE ID_utilisateur = ?");
        $stmt->execute([$userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result['Role'] ?? null; // Retourne null si aucun rôle trouvé
    }
}
?>
