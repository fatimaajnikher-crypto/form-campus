<?php
session_start();
require_once 'connexion.php';

// Vérifier que l'utilisateur est admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin'])) {
    header('Location: login.php');
    exit();
}

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$message = '';
$message_type = '';

// Récupérer les messages de session
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $message_type = isset($_SESSION['message_type']) ? $_SESSION['message_type'] : 'info';
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}

// Traiter l'action de suppression
if ($action === 'delete' && isset($_GET['id'])) {
    try {
        $id = (int)$_GET['id'];
        
        // Vérifier que la formation existe
        $stmt = $pdo->prepare("SELECT id FROM formations WHERE id = ?");
        $stmt->execute([$id]);
        
        if ($stmt->rowCount() > 0) {
            // Supprimer les inscriptions liées
            $stmt = $pdo->prepare("DELETE FROM inscriptions WHERE id_formation = ?");
            $stmt->execute([$id]);
            
            // Supprimer la formation
            $stmt = $pdo->prepare("DELETE FROM formations WHERE id = ?");
            $stmt->execute([$id]);
            
            $_SESSION['message'] = 'Formation supprimée avec succès';
            $_SESSION['message_type'] = 'success';
        }
    } catch (PDOException $e) {
        $_SESSION['message'] = 'Erreur lors de la suppression';
        $_SESSION['message_type'] = 'error';
    }
    header('Location: admin_formations.php');
    exit();
}

// Récupérer toutes les formations
try {
    $stmt = $pdo->query("SELECT * FROM formations ORDER BY titre");
    $formations = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $formations = [];
    $message = 'Erreur lors du chargement des formations';
    $message_type = 'error';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form'Campus - Gestion des Formations</title>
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
                    <li><a href="admin_inscriptions.php"> Inscriptions</a></li>
                    
                      
                     <li><a  href="logout.php" class="btn-logout">Deconnexion</a></li>

                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section class="formations-section">
            <div class="formations-header">
                <h2> Gestion des Formations</h2>
                <a href="admin_formation_edit.php" class="btn btn-success">➕ Ajouter Formation</a>
            </div>

            <?php if (!empty($message)): ?>
                <div class="message <?php echo $message_type; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <?php if (count($formations) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th> Titre</th>
                            <th> Catégorie</th>
                            <th> Durée (h)</th>
                            <th> Prix (dh)</th>
                            <th> Description</th>
                            <th> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($formations as $formation): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($formation['titre']); ?></td>
                                <td><?php echo htmlspecialchars($formation['categorie']); ?></td>
                                <td><?php echo $formation['duree']; ?></td>
                                <td><?php echo number_format($formation['prix'], 2, ',', '.'); ?></td>
                                <td><?php echo htmlspecialchars(substr($formation['description'], 0, 50)) . '...'; ?></td>
                                <td>
                                    <div class="table-actions">
                                        <a href="admin_formation_edit.php?id=<?php echo $formation['id']; ?>" class="btn btn-primary">Modifier</a>
                                        <a href="admin_formations.php?action=delete&id=<?php echo $formation['id']; ?>" 
                                           onclick="return confirmDelete('Êtes-vous sûr de vouloir supprimer cette formation et tous les inscrits associés ?');" 
                                           class="btn btn-danger"> Supprimer</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="message info">Aucune formation trouvée.</p>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <nav>
            <a href="index.php">Accueil</a>
            <a href="admin_formations.php">Gestion</a>
            <a href="admin_inscriptions.php">Inscriptions</a>
        </nav>
        <div style="display: flex; justify-content: space-between; align-items: center; width: 100%; gap: 20px; flex-wrap: wrap;">
            <p>&copy; 2025 Form'Campus. Tous droits réservés.</p>
        </div>
    </footer>

    <script src="js/validation.js"></script>
</body>
</html>