<?php
require_once '../includes/config.php';
require_once '../includes/header_admin.php';
$admin_nom = $_SESSION['admin']['nom'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            background-color: #fff5e1;
            font-family: 'Segoe UI', sans-serif;
            padding: 30px;
        }
        h2 {
            text-align: center;
            color: #5c4033;
            margin-bottom: 40px;
        }
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            max-width: 1000px;
            margin: 0 auto;
        }
        .card {
            background-color: white;
            border-radius: 10px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.2s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card a {
            text-decoration: none;
            color: #5c4033;
            font-weight: bold;
            font-size: 16px;
        }
        .card-icon {
            font-size: 40px;
            margin-bottom: 10px;
        }
        /* Carte spéciale pour les événements */
        .card.event-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card.event-card a {
            color: white;
        }
        .logout-link {
            text-align: center;
            margin-top: 40px;
        }
        .logout-link a {
            background-color: #5c4033;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
        }
        .logout-link a:hover {
            background-color: #3e2b1f;
        }
    </style>
</head>
<body>
    <h2>Bienvenue <?= htmlspecialchars($admin_nom) ?> 👋</h2>
    <div class="dashboard-grid">
        <div class="card">
            <div class="card-icon">📝</div>
            <a href="presentation_gestion.php">Gérer la Présentation</a>
        </div>
        <div class="card">
            <div class="card-icon">📅</div>
            <a href="calendrier_gestion.php">Programme Liturgique</a>
        </div>
        <div class="card">
            <div class="card-icon">📣</div>
            <a href="annonces_gestion.php">Gérer les Annonces</a>
        </div>
        <div class="card">
            <div class="card-icon">🤝</div>
            <a href="groupes_priere_gestion.php">Réalité d'alliance</a>
        </div>
        <div class="card">
            <div class="card-icon">🗓️</div>
            <a href="groupe_evenements_gestion.php">Événements de Groupe</a>
        </div>
        <div class="card">
            <div class="card-icon">🖼️</div>
            <a href="galerie_gestion.php">Galerie Photos/Vidéos</a>
        </div>
        <div class="card">
            <div class="card-icon">🧮</div>
            <a href="programme_gestion.php">Programme annuele des activitées</a>
        </div>
        
        <!-- NOUVELLE CARTE ÉVÉNEMENTS -->
        <div class="card">
            <div class="card-icon">🎄</div>
            <a href="evenements_gestion.php">Événements</a>
        </div>
        
        <div class="card">
            <div class="card-icon">🔗</div>
            <a href="https://www.facebook.com/share/1CCb8x5F7t/?mibextid=wwXIfr" target="_blank">Page Facebook</a>
        </div>
        <div class="card">
            <div class="card-icon">🗣️</div>
            <a href="commentaires_gestion.php">Commentaires visiteurs</a>
        </div>
    </div>
    <div class="logout-link">
        <a href="logout.php">Se déconnecter</a>
    </div>
</body>
</html>