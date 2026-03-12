<?php
session_start();
require_once 'connexion.php';

// Vérifier que l'utilisateur est admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin'])) {
    header('Location: login.php');
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$formation = null;
$action = $id > 0 ? 'edit' : 'add';
$errors = [];

// Récupérer la formation si c'est une édition
if ($action === 'edit') {
    try {
        $stmt = $pdo->prepare("SELECT * FROM formations WHERE id = ?");
        $stmt->execute([$id]);
        $formation = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$formation) {
            $_SESSION['message'] = 'Formation non trouvée';
            $_SESSION['message_type'] = 'error';
            header('Location: admin_formations.php');
            exit();
        }
    } catch (PDOException $e) {
        $_SESSION['message'] = 'Erreur lors du chargement';
        $_SESSION['message_type'] = 'error';
        header('Location: admin_formations.php');
        exit();
    }
}

// Traiter le formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = isset($_POST['titre']) ? trim($_POST['titre']) : '';
    $categorie = isset($_POST['categorie']) ? trim($_POST['categorie']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $duree = isset($_POST['duree']) ? (int)$_POST['duree'] : 0;
    $prix = isset($_POST['prix']) ? (float)$_POST['prix'] : 0;
    
    // Validation
    if (empty($titre)) $errors[] = 'Le titre est obligatoire';
    if (empty($categorie)) $errors[] = 'La catégorie est obligatoire';
    if (empty($description)) $errors[] = 'La description est obligatoire';
    if ($duree <= 0) $errors[] = 'La durée doit être supérieure à 0';
    if ($prix <= 0) $errors[] = 'Le prix doit être supérieur à 0';
    
    if (empty($errors)) {
        try {
            if ($action === 'edit') {
                // UPDATE
                $stmt = $pdo->prepare("
                    UPDATE formations 
                    SET titre = ?, categorie = ?, description = ?, duree = ?, prix = ?
                    WHERE id = ?
                ");
                $stmt->execute([$titre, $categorie, $description, $duree, $prix, $id]);
                $_SESSION['message'] = 'Formation modifiée avec succès';
            } else {
                // INSERT
                $stmt = $pdo->prepare("
                    INSERT INTO formations (titre, categorie, description, duree, prix)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([$titre, $categorie, $description, $duree, $prix]);
                $_SESSION['message'] = 'Formation ajoutée avec succès';
            }
            $_SESSION['message_type'] = 'success';
            header('Location: admin_formations.php');
            exit();
        } catch (PDOException $e) {
            $errors[] = 'Erreur lors de l\'enregistrement';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form'Campus - <?php echo $action === 'edit' ? 'Modifier' : 'Ajouter'; ?> Formation</title>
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
                    <li><a href="admin_formations.php"> Gestion Formations</a></li>
                    <li><span class="user-info">👤 Admin</span></li>
                      
                     <li><a  href="logout.php" class="btn-logout">Deconnexion</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="admin-container">
        <div class="form-card">
            <div class="form-header-section">
                <div class="form-icon"><?php echo $action === 'edit' ? '✏️' : '➕'; ?></div>
                <h1 class="form-title"><?php echo $action === 'edit' ? 'Modifier Formation' : 'Ajouter Formation'; ?></h1>
                <p class="form-subtitle"><?php echo $action === 'edit' ? 'Mettez à jour les détails de la formation' : 'Créez une nouvelle formation pour vos apprenants'; ?></p>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="error-alert">
                    <div class="error-icon">⚠️</div>
                    <div class="error-content">
                        <h3>Erreurs de validation</h3>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>

            <form method="POST" class="admin-form">
                <div class="form-section">
                    <h2 class="section-title">📚 Informations Principales</h2>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="titre">📖 Titre de la Formation *</label>
                            <input type="text" id="titre" name="titre" placeholder="ex: Introduction à Python" value="<?php echo $formation ? htmlspecialchars($formation['titre']) : ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="categorie">📁 Catégorie *</label>
                            <input type="text" id="categorie" name="categorie" placeholder="ex: Programmation, Web, Cloud..." value="<?php echo $formation ? htmlspecialchars($formation['categorie']) : ''; ?>" required>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h2 class="section-title">📝 Contenu</h2>
                    
                    <div class="form-group">
                        <label for="description">Description Détaillée *</label>
                        <textarea id="description" name="description" placeholder="Décrivez le contenu, les objectifs et les pré-requis de la formation..." rows="8" required><?php echo $formation ? htmlspecialchars($formation['description']) : ''; ?></textarea>
                        <span class="char-count">Minimum 50 caractères recommandé</span>
                    </div>
                </div>

                <div class="form-section">
                    <h2 class="section-title">⏱️ Détails Pratiques</h2>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="duree">Durée (heures) *</label>
                            <input type="number" id="duree" name="duree" placeholder="ex: 40" value="<?php echo $formation ? $formation['duree'] : ''; ?>" min="1" required>
                        </div>

                        <div class="form-group">
                            <label for="prix">💰 Prix (dh) *</label>
                            <input type="number" id="prix" name="prix" step="0.01" placeholder="ex: 99.99" value="<?php echo $formation ? $formation['prix'] : ''; ?>" min="0.01" required>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><?php echo $action === 'edit' ? '✏️ Modifier Formation' : '➕ Ajouter Formation'; ?></button>
                    <a href="admin_formations.php" class="btn btn-secondary">← Retour à la gestion</a>
                </div>
            </form>
        </div>
    </main>

    <footer>
        <nav>
            <a href="index_modern.php">Accueil</a>
            <a href="admin_formations.php">Gestion</a>
            <a href="logout.php">Déconnexion</a>
        </nav>
        <div style="display: flex; justify-content: space-between; align-items: center; width: 100%; gap: 20px; flex-wrap: wrap;">
            <p>&copy; 2025 Form'Campus. Tous droits réservés.</p>
        </div>
    </footer>

    <script src="js/validation.js"></script>
</body>
</html>