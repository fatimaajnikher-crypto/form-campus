<?php
session_start();
require_once 'connexion.php';

$formation_id = isset($_GET['formation']) ? (int)$_GET['formation'] : '';
$errors = [];
$success = '';
$nom = $prenom = $email = $tel = $commentaire = '';
$id_formation = 0;

// Récupérer les formations
try {
    $stmt = $pdo->query("SELECT id, titre FROM formations ORDER BY titre");
    $formations = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $formations = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
    $prenom = isset($_POST['prenom']) ? trim($_POST['prenom']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $tel = isset($_POST['tel']) ? trim($_POST['tel']) : '';
    $id_formation = isset($_POST['id_formation']) ? (int)$_POST['id_formation'] : 0;
    $commentaire = isset($_POST['commentaire']) ? trim($_POST['commentaire']) : '';

    // Validations
    if ($nom === '') $errors[] = 'Le nom est requis.';
    if ($prenom === '') $errors[] = 'Le prénom est requis.';
    if ($email === '') $errors[] = 'L\'email est requis.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide.';
    if ($tel === '') $errors[] = 'Le téléphone est requis.';
    if ($id_formation <= 0) $errors[] = 'Veuillez choisir une formation.';

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO inscriptions (nom, prenom, email, tel, id_formation, commentaire) 
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([$nom, $prenom, $email, $tel, $id_formation, $commentaire]);
            $success = 'Inscription réussie ! Nous vous enverrons une confirmation par email.';
            $nom = $prenom = $email = $tel = $commentaire = '';
            $id_formation = 0;
        } catch (PDOException $e) {
            $errors[] = 'Erreur lors de l\'inscription. Veuillez réessayer.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Inscrivez-vous à une de nos formations professionnelles">
    <title>Form'Campus - S'inscrire</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background:linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
        }

        .login-container {
            display: flex;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        .login-container::before {
            content: 'Bienvenue sur Form\'Campus';
            position: absolute;
            font-size: 5em;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.08);
            white-space: normal;
            text-align: center;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-15deg);
            z-index: 0;
            line-height: 1.4;
            width: 600px;
            word-break: break-word;
            letter-spacing: 2px;
            pointer-events: none;
        }

        .login-container::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.05) 0%, transparent 50%);
            z-index: 0;
            pointer-events: none;
        }

        .login-left {
            display: none;
        }

        .login-left-content {
            display: none;
        }

        .login-left h1 {
            display: none;
        }

        .login-left p {
            display: none;
        }

        .login-right {
            background: transparent;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px 50px;
            overflow-y: auto;
            animation: fadeInUp 0.8s ease-out;
            width: 100%;
            height: 100%;
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }

        .login-form-wrapper {
            width: 100%;
            max-width: 550px;
            background: white;
            padding: 50px 40px;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .login-form-wrapper h2 {
            font-size: 2.2em;
            color: #1a1a1a;
            margin-bottom: 8px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .login-form-wrapper > p {
            color: #666;
            margin-bottom: 35px;
            font-size: 0.98em;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #333;
            font-weight: 600;
            font-size: 0.93em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 0.98em;
            transition: all 0.3s ease;
            font-family: inherit;
            background: #fafafa;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #999;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.12),
                        0 4px 12px rgba(102, 126, 234, 0.15);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .login-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.05em;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 25px;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .login-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .login-btn:active {
            transform: translateY(-1px);
        }

        .success-message {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: white;
            padding: 16px 18px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-left: 4px solid #2e7d32;
            animation: slideInUp 0.4s ease-out;
        }

        .error-message {
            background: linear-gradient(135deg, #f44336 0%, #e53935 100%);
            color: white;
            padding: 16px 18px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-left: 4px solid #c62828;
            animation: slideInUp 0.4s ease-out;
        }

        .error-message p {
            margin: 8px 0;
            line-height: 1.5;
        }

        .form-info {
            text-align: center;
            color: #999;
            font-size: 0.88em;
            margin-top: 25px;
            line-height: 1.5;
        }

        @media (max-width: 768px) {
            .login-container {
                padding: 15px;
            }

            .login-right {
                padding: 40px 25px;
                max-width: 100%;
            }

            .login-form-wrapper {
                width: 100%;
            }

            .login-form-wrapper h2 {
                font-size: 1.8em;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .login-left {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Colonne gauche : Illustration -->
        <div class="login-left">
            <div class="login-left-content">
                <h1>Bienvenue sur Form'Campus</h1>
                <p>Rejoignez des milliers de professionnels en formation. Accélérez votre carrière avec nos formations de qualité.</p>
            </div>
        </div>

        <!-- Colonne droite : Formulaire -->
        <div class="login-right">
            <div class="login-form-wrapper">
                <h2>S'inscrire</h2>
                <p>Remplissez vos informations pour commencer</p>

                <?php if ($success): ?>
                    <div class="success-message">✅ <?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                    <div class="error-message">
                        <?php foreach ($errors as $error): ?>
                            <p>❌ <?php echo htmlspecialchars($error); ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="inscription.php">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nom">Nom </label>
                            <input type="text" id="nom" name="nom" placeholder="Votre nom" value="<?php echo htmlspecialchars($nom); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="prenom">Prénom</label>
                            <input type="text" id="prenom" name="prenom" placeholder="Votre prénom" value="<?php echo htmlspecialchars($prenom); ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="votre.email@exemple.com" value="<?php echo htmlspecialchars($email); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="tel">Téléphone</label>
                            <input type="tel" id="tel" name="tel" placeholder="06 12 34 56 78" value="<?php echo htmlspecialchars($tel); ?>" required>
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label for="id_formation">Formation</label>
                        <select id="id_formation" name="id_formation" required>
                            <option value="">  Sélectionnez une formation   </option>
                            <?php foreach ($formations as $formation): ?>
                                <option value="<?php echo $formation['id']; ?>" 
                                    <?php echo ($id_formation == $formation['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($formation['titre']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label for="commentaire">Commentaire</label>
                        <textarea id="commentaire" name="commentaire" placeholder="Parlez-nous de votre motivation..." rows="3"><?php echo htmlspecialchars($commentaire); ?></textarea>
                    </div>

                    <button type="submit" class="login-btn">S'inscrire</button>

                    <p class="form-info"> Vous recevrez une confirmation par email après votre inscription</p>
                </form>
            </div>
        </div>
    </div>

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
                <a href="tel:+33123456789">+212 7 66 69 32 04 </a>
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