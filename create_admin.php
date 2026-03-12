<?php
// Script pour créer l'utilisateur admin
require_once 'connexion.php';

$username = 'admin';
$password = 'admin123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

try {
    // Vérifier si l'utilisateur existe déjà
    $stmt = $pdo->prepare('SELECT id FROM users WHERE login = ?');
    $stmt->execute([$username]);
    
    if ($stmt->fetch()) {
        echo "✅ L'utilisateur 'admin' existe déjà.<br>";
    } else {
        // Insérer le nouvel utilisateur
        $stmt = $pdo->prepare('INSERT INTO users (login, password) VALUES (?, ?)');
        $stmt->execute([$username, $hashed_password]);
        echo "✅ Utilisateur 'admin' créé avec succès !<br>";
    }
    
    echo "Username: <strong>admin</strong><br>";
    echo "Mot de passe: <strong>admin123</strong><br>";
    echo "<br><a href='login.php'>➜ Aller à la page de connexion</a>";
} catch (PDOException $e) {
    echo "❌ Erreur: " . $e->getMessage();
}
?>