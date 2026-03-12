<?php
session_start();
require_once 'connexion.php';

// Vérifier que l'utilisateur est admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin'])) {
    header('Location: login.php');
    exit();
}

$filter_formation = isset($_GET['formation']) ? (int)$_GET['formation'] : 0;

// Récupérer toutes les formations pour le filtre
try {
    $stmt = $pdo->query("SELECT id, titre FROM formations ORDER BY titre");
    $formations = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $formations = [];
}

// Récupérer les inscriptions
try {
    if ($filter_formation > 0) {
        $stmt = $pdo->prepare("
            SELECT i.*, f.titre as formation_titre
            FROM inscriptions i
            JOIN formations f ON i.id_formation = f.id
            WHERE i.id_formation = ?
            ORDER BY i.date_inscription DESC
        ");
        $stmt->execute([$filter_formation]);
    } else {
        $stmt = $pdo->query("
            SELECT i.*, f.titre as formation_titre
            FROM inscriptions i
            JOIN formations f ON i.id_formation = f.id
            ORDER BY i.date_inscription DESC
        ");
    }
    $inscriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $inscriptions = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form'Campus - Inscriptions</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .admin-container {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(240, 147, 251, 0.05) 100%);
            min-height: calc(100vh - 250px);
            padding: 50px 30px;
            position: relative;
            overflow: hidden;
        }

        .admin-container::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(102, 126, 234, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .admin-container::after {
            content: '';
            position: absolute;
            bottom: -20%;
            left: -5%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(240, 147, 251, 0.08) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .inscriptions-card {
            background: white;
            border-radius: 24px;
            padding: 50px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            animation: fadeInUp 0.8s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
            border: 1px solid rgba(102, 126, 234, 0.08);
            position: relative;
            z-index: 1;
        }

        .admin-title {
            font-size: 2.8em;
            color: #1a1a2e;
            margin-bottom: 35px;
            font-weight: 900;
            letter-spacing: -1.5px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .filter-group {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 30px;
            border-radius: 18px;
            margin-bottom: 35px;
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 12px 32px rgba(102, 126, 234, 0.15);
            position: relative;
            overflow: hidden;
        }

        .filter-group::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            border-radius: 50%;
        }

        .filter-group label {
            font-weight: 800;
            margin-bottom: 15px;
            display: block;
            font-size: 1.15em;
            letter-spacing: 0.5px;
            position: relative;
            z-index: 1;
        }

        .filter-group select {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 12px;
            font-size: 1em;
            cursor: pointer;
            background: white;
            color: #333;
            font-weight: 600;
            transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            z-index: 1;
        }

        .filter-group select:hover {
            border-color: rgba(255, 255, 255, 0.6);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            background: linear-gradient(white, white);
        }

        .filter-group select:focus {
            outline: none;
            border-color: white;
            box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.2);
        }

        .inscriptions-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.08);
            animation: slideDown 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .inscriptions-table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            color: white;
        }

        .inscriptions-table th {
            padding: 22px 18px;
            text-align: left;
            font-weight: 800;
            letter-spacing: 0.6px;
            font-size: 0.95em;
            text-transform: uppercase;
            border-bottom: 2px solid rgba(255, 255, 255, 0.2);
        }

        .inscriptions-table td {
            padding: 18px 18px;
            border-bottom: 1px solid #e9ecef;
            color: #333;
            font-size: 0.95em;
            font-weight: 500;
        }

        .inscriptions-table tbody tr {
            transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
        }

        .inscriptions-table tbody tr::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 3px;
            background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
            transform: scaleY(0);
            transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
            transform-origin: center;
        }

        .inscriptions-table tbody tr:hover {
            background: linear-gradient(90deg, rgba(102, 126, 234, 0.08) 0%, rgba(240, 147, 251, 0.08) 100%);
            box-shadow: inset 0 0 0 1px rgba(102, 126, 234, 0.15);
            transform: translateX(4px);
        }

        .inscriptions-table tbody tr:hover::before {
            transform: scaleY(1);
        }

        .inscriptions-table tbody tr:last-child td {
            border-bottom: none;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .empty-message {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            color: #667eea;
            font-weight: 600;
            font-size: 1.1em;
            border-left: 4px solid #667eea;
        }

        .stats-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 12px 32px rgba(102, 126, 234, 0.25);
            animation: fadeInUp 0.8s ease backwards;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.15);
            transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .stat-box::before {
            content: '';
            position: absolute;
            top: 0;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.2) 0%, transparent 50%);
            transition: all 0.6s ease;
        }

        .stat-box:hover {
            transform: translateY(-8px) scale(1.05);
            box-shadow: 0 18px 48px rgba(102, 126, 234, 0.4);
            border-color: rgba(255, 255, 255, 0.3);
            background: linear-gradient(135deg, #5a68d8 0%, #6b3fa0 100%);
        }

        .stat-box:hover::before {
            right: -20%;
        }

        .stat-number {
            font-size: 3.5em;
            font-weight: 900;
            margin-bottom: 12px;
            letter-spacing: -2px;
            background: linear-gradient(135deg, #ffffff 0%, #f0f0f0 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            font-size: 1em;
            opacity: 0.95;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
        }

        /* Amélioration avancée du Header Admin */
        header {
            background: linear-gradient(135deg, #5a4a9e 0%, #764ba2 50%, #667eea 100%) !important;
            box-shadow: 0 20px 60px rgba(90, 74, 158, 0.4), 0 0 40px rgba(102, 126, 234, 0.15) !important;
            border-bottom: 4px solid #667eea !important;
            backdrop-filter: blur(10px) !important;
            position: relative !important;
            overflow: hidden !important;
        }

        header::before {
            content: '' !important;
            position: absolute !important;
            top: 0 !important;
            left: -100% !important;
            width: 200% !important;
            height: 100% !important;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent) !important;
            animation: shimmer 3s infinite !important;
        }

        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        .header-container {
            max-width: 1400px !important;
            margin: 0 auto !important;
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            padding: 0 30px !important;
            height: 80px !important;
            position: relative !important;
            z-index: 1 !important;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 26px;
            font-weight: 900;
            color: white;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            letter-spacing: -0.5px;
        }

        .logo img {
            height: 55px;
            width: 55px;
            filter: drop-shadow(0 6px 16px rgba(0, 0, 0, 0.3));
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.1);
            padding: 4px;
        }

        .logo:hover {
            transform: scale(1.08) rotateZ(1deg);
            text-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        .logo:hover img {
            filter: drop-shadow(0 8px 24px rgba(102, 126, 234, 0.5));
            transform: translateY(-2px);
        }

        nav {
            flex: 1;
            margin-left: 40px;
        }

        nav ul {
            display: flex !important;
            gap: 8px !important;
            align-items: center !important;
            list-style: none !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        nav ul li {
            position: relative !important;
        }

        nav ul li a {
            color: white !important;
            text-decoration: none !important;
            font-weight: 700 !important;
            padding: 12px 18px !important;
            border-radius: 10px !important;
            transition: all 0.3s ease !important;
            display: inline-block !important;
            position: relative !important;
            letter-spacing: 0.3px !important;
            font-size: 14px !important;
        }

        nav ul li a::before {
            content: '' !important;
            position: absolute !important;
            bottom: 0 !important;
            left: 0 !important;
            width: 0 !important;
            height: 3px !important;
            background: linear-gradient(90deg, #fff 0%, #f0f0f0 100%) !important;
            transition: width 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
            border-radius: 3px !important;
        }

        nav ul li a:hover {
            background: rgba(255, 255, 255, 0.2) !important;
            transform: translateY(-3px) !important;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2) !important;
        }

        nav ul li a:hover::before {
            width: 100% !important;
        }

        .user-info {
            background: rgba(255, 255, 255, 0.2) !important;
            padding: 12px 18px !important;
            border-radius: 10px !important;
            font-weight: 700 !important;
            color: white !important;
            display: inline-block !important;
            font-size: 14px !important;
            border: 2px solid rgba(255, 255, 255, 0.3) !important;
            transition: all 0.3s ease !important;
            letter-spacing: 0.3px !important;
            box-shadow: inset 0 0 10px rgba(0, 0, 0, 0.1) !important;
        }

        .user-info:hover {
            background: rgba(255, 255, 255, 0.3) !important;
            border-color: rgba(255, 255, 255, 0.5) !important;
            transform: translateY(-2px) !important;
        }

        nav ul li form {
            display: inline !important;
            margin: 0 !important;
        }

        nav ul li form button {
            background: linear-gradient(135deg, #ff6b6b 0%, #d63031 100%) !important;
            color: white !important;
            border: none !important;
            padding: 12px 24px !important;
            border-radius: 10px !important;
            cursor: pointer !important;
            font-weight: 700 !important;
            font-size: 14px !important;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
            margin-left: 5px !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
            box-shadow: 0 6px 20px rgba(255, 107, 107, 0.3) !important;
            position: relative !important;
            overflow: hidden !important;
        }

        nav ul li form button::before {
            content: '' !important;
            position: absolute !important;
            top: 0 !important;
            left: -100% !important;
            width: 100% !important;
            height: 100% !important;
            background: rgba(255, 255, 255, 0.2) !important;
            transition: left 0.4s ease !important;
            z-index: -1 !important;
        }

        nav ul li form button:hover {
            transform: translateY(-4px) !important;
            box-shadow: 0 10px 30px rgba(255, 107, 107, 0.5) !important;
            letter-spacing: 1px !important;
        }

        nav ul li form button:hover::before {
            left: 100% !important;
        }

        nav ul li form button:active {
            transform: translateY(-2px) !important;
            box-shadow: 0 4px 12px rgba(255, 107, 107, 0.4) !important;
        }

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
    </style>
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
                    <li><a href="admin_inscriptions.php">Inscriptions</a></li>
                    
                    
                     <li><a  href="logout.php" class="btn-logout">Deconnexion</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="admin-container">
        <div class="inscriptions-card">
            <h1 class="admin-title"> Gestion des Inscriptions</h1>

            <?php 
                $total_inscriptions = count($inscriptions);
            ?>

            <div class="stats-info">
                <div class="stat-box">
                    <div class="stat-number"><?php echo $total_inscriptions; ?></div>
                    <div class="stat-label">Total Inscrits</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number"><?php echo count($formations); ?></div>
                    <div class="stat-label">Formations</div>
                </div>
            </div>

            <div class="filter-group">
                <label for="filter"> Filtrer par formation :</label>
                <form method="GET" style="display: flex; gap: 10px; margin-top: 15px;">
                    <select id="filter" name="formation" onchange="this.form.submit()">
                        <option value=""> Toutes les formations </option>
                        <?php foreach ($formations as $formation): ?>
                            <option value="<?php echo $formation['id']; ?>" 
                                <?php echo ($filter_formation == $formation['id']) ? 'selected' : ''; ?>>
                                 <?php echo htmlspecialchars($formation['titre']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>

            <?php if (count($inscriptions) > 0): ?>
                <table class="inscriptions-table">
                    <thead>
                        <tr>
                            <th> Nom</th>
                            <th> Prénom</th>
                            <th>Email</th>
                            <th> Téléphone</th>
                            <th>Formation</th>
                            <th> Date d'inscription</th>
                            <th> Commentaire  </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($inscriptions as $inscription): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($inscription['nom']); ?></strong></td>
                                <td><?php echo htmlspecialchars($inscription['prenom']); ?></td>
                                <td><?php echo htmlspecialchars($inscription['email']); ?></td>
                                <td><?php echo htmlspecialchars($inscription['tel']); ?></td>
                                <td><span style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-weight: 600;"><?php echo htmlspecialchars($inscription['formation_titre']); ?></span></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($inscription['date_inscription'])); ?></td>
                                <td><?php echo htmlspecialchars(substr($inscription['commentaire'], 0, 50)); ?><?php echo strlen($inscription['commentaire']) > 50 ? '...' : ''; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-message">
                    <?php echo $filter_formation > 0 ? 'Aucune inscription pour cette formation.' : ' Aucune inscription trouvée.'; ?>
                </div>
            <?php endif; ?>

            <div style="margin-top: 30px; text-align: center;">
                <a href="admin_formations.php" class="btn btn-success" style="padding: 14px 40px; font-size: 1em;">← Retour à la gestion des formations</a>
            </div>
        </div>
    </main>

    <footer>
        <nav>
            <a href="index_modern.php">Accueil</a>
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