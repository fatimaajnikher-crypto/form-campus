<?php
session_start();
require_once 'connexion.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Découvrez toutes nos formations professionnelles">
    <title>Form'Campus - Formations</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo">
                <img src="images/logooma.png" alt="Logo Form'Campus">
                <span>Form'Campus</span>
            </div>
            <nav>
                <ul>
                    <li><a href="index_modern.php">Accueil</a></li>
                    <li><a href="formations.php">Formations</a></li>
                    <li><a href="inscription.php">S'inscrire</a></li>
                    <?php if (isset($_SESSION['user_id']) && isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                        <li><a href="admin_formations.php">Gestion Formations</a></li>
                       
                    <?php endif; ?>
                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <li><a href="login.php" class="btn-login">Connexion</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section class="formations-section">
            <div class="formations-header">
                <h2>📚 Nos Formations Complètes</h2>
                <p style="color: #7f8c8d; margin-top: 5px;">Choisissez parmi nos formations professionnelles et commencez votre apprentissage</p>
            </div>

            <?php
            try {
                $stmt = $pdo->query("SELECT * FROM formations ORDER BY titre");
                $formations = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if (count($formations) > 0) {
                    foreach ($formations as $formation) {
                        echo '<div class="formation-item">';
                        echo '<div class="formation-title">📖 ' . htmlspecialchars($formation['titre']) . '</div>';
                        echo '<div class="formation-meta">';
                        echo '<span>📁 Catégorie: ' . htmlspecialchars($formation['categorie']) . '</span>';
                        echo '<span>⏱️ Durée: ' . $formation['duree'] . 'h</span>';
                        echo '<span>💰 Prix: ' . number_format($formation['prix'], 2, ',', '.') . ' dh</span>';
                        echo '</div>';
                        echo '<div class="formation-description">' . htmlspecialchars($formation['description']) . '</div>';
                        echo '<div class="formation-footer">';
                        echo '<span class="formation-price">💰 ' . number_format($formation['prix'], 2, ',', '.') . ' dh</span>';
                        echo '<a href="inscription.php?formation=' . $formation['id'] . '" class="btn btn-primary">S\'inscrire →</a>';
                        echo '</div>';
                        echo '</div>';
                    }
                } else {
                    echo '<p class="message info">Aucune formation disponible pour le moment.</p>';
                }
            } catch (PDOException $e) {
                echo '<p class="message error">Erreur lors du chargement des formations</p>';
            }
            ?>
        </section>
    </main>

    <footer>
        <div class="footer-container">
            <div class="footer-column">
                <h4>🎓 Navigation</h4>
                <a href="index_modern.php">Accueil</a>
                <a href="formations.php">Formations</a>
                <a href="inscription.php">S'inscrire</a>
            </div>
            <div class="footer-column">
                <h4>🔗 Ressources</h4>
                <a href="formations.php">Tous les cours</a>
                <a href="index_modern.php">À Propos</a>
                <a href="#contact">Contact</a>
            </div>
            <div class="footer-column">
                <h4>👥 Compte</h4>
                <a href="login.php">Connexion Admin</a>
                <a href="inscription.php">Nouvelle Inscription</a>
            </div>
            <div class="footer-column">
                <h4>📞 Support</h4>
                <a href="mailto:contact@formcampus.fr">FormCampus@gmail.com</a>
                <a href="tel:+33123456789">+212 7 66 69 32 04</a>
                <a href="#">Chat Support 24/7</a>
            </div>
        </div>
            </div>
            <p>&copy; 2025 Form'Campus. Tous droits réservés. | <a href="#" style="color: white; opacity: 0.8;">Politique de Confidentialité</a> | <a href="#" style="color: white; opacity: 0.8;">Conditions d'utilisation</a></p>
        </div>
    </footer>

    <script src="js/validation.js"></script>
</body>
</html>