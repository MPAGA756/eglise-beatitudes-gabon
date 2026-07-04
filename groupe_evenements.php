<?php
require_once 'includes/config.php';
require_once 'includes/check_evenements.php';

// Vérifier que l'ID du groupe est présent et numérique
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Groupe invalide.");
}

$id = intval($_GET['id']);

// Récupérer le groupe
$stmt = $conn->prepare("SELECT * FROM groupes_priere WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$groupe = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$groupe) {
    die("Groupe introuvable.");
}

// Récupérer les événements de ce groupe (les plus proches d'abord)
$evenements = [];
$stmt = $conn->prepare("SELECT * FROM groupe_evenements WHERE groupe_id = ? ORDER BY date_evenement ASC");
if ($stmt) {
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $evenements = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

$aujourdhui = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Événements — <?= htmlspecialchars($groupe['nom']) ?></title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f7f7f7;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 20px;
        }
        .page-header {
            text-align: center;
            background-color: #fff5e6;
            border-radius: 12px;
            padding: 24px 20px;
            margin-bottom: 24px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .page-header h1 {
            margin: 0 0 6px;
            color: #333;
            font-size: 24px;
        }
        .page-header p {
            margin: 0;
            color: #666;
        }
        .event-list {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }
        .event-card {
            display: flex;
            gap: 18px;
            background: #fff;
            border-radius: 12px;
            padding: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border-left: 5px solid #5c4033;
        }
        .event-card.passe {
            opacity: 0.6;
            border-left-color: #aaa;
        }
        .event-photo {
            flex: 0 0 160px;
            height: 120px;
            border-radius: 8px;
            object-fit: cover;
            background: #eee;
        }
        .event-body {
            flex: 1;
            min-width: 0;
        }
        .event-date {
            display: inline-block;
            background: #5c4033;
            color: white;
            font-size: 12px;
            font-weight: bold;
            padding: 4px 10px;
            border-radius: 20px;
            margin-bottom: 8px;
        }
        .event-card.passe .event-date {
            background: #999;
        }
        .event-title {
            margin: 0 0 6px;
            font-size: 18px;
            color: #333;
        }
        .event-lieu {
            color: #5c4033;
            font-size: 14px;
            margin-bottom: 8px;
        }
        .event-desc {
            color: #555;
            font-size: 14px;
            line-height: 1.5;
            white-space: pre-line;
        }
        .empty-state {
            text-align: center;
            color: #888;
            padding: 50px 20px;
            background: #fff;
            border-radius: 12px;
        }
        .buttons {
            display: flex;
            justify-content: center;
            margin-top: 30px;
        }
        .btn-back {
            text-decoration: none;
            color: white;
            background: #0066cc;
            padding: 10px 20px;
            border-radius: 6px;
            transition: background 0.3s ease;
        }
        .btn-back:hover { background: #004999; }

        @media (max-width: 600px) {
            .event-card { flex-direction: column; }
            .event-photo { width: 100%; flex-basis: auto; height: 160px; }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="page-header">
        <h1>🗓️ Événements — <?= htmlspecialchars($groupe['nom']) ?></h1>
        <p>Retrouvez ici les prochains rendez-vous de ce groupe.</p>
    </div>

    <?php if (empty($evenements)): ?>
        <div class="empty-state">
            Aucun événement n'a encore été annoncé pour ce groupe.
        </div>
    <?php else: ?>
        <div class="event-list">
            <?php foreach ($evenements as $ev):
                $estPasse = $ev['date_evenement'] < $aujourdhui;
            ?>
                <div class="event-card <?= $estPasse ? 'passe' : '' ?>">
                    <?php if (!empty($ev['image'])): ?>
                        <img class="event-photo" src="uploads/<?= htmlspecialchars($ev['image']) ?>" alt="<?= htmlspecialchars($ev['titre']) ?>">
                    <?php endif; ?>
                    <div class="event-body">
                        <span class="event-date">
                            <?= date('d/m/Y', strtotime($ev['date_evenement'])) ?>
                            <?= $estPasse ? ' · Terminé' : '' ?>
                        </span>
                        <h3 class="event-title"><?= htmlspecialchars($ev['titre']) ?></h3>
                        <?php if (!empty($ev['lieu'])): ?>
                            <div class="event-lieu">📍 <?= htmlspecialchars($ev['lieu']) ?></div>
                        <?php endif; ?>
                        <?php if (!empty($ev['description'])): ?>
                            <div class="event-desc"><?= nl2br(htmlspecialchars($ev['description'])) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="buttons">
        <a href="k4ly?id=<?= $id ?>" class="btn-back">← Retour au groupe</a>
    </div>
</div>
<?php if ($mode_noel_active): ?>
    <script src="assets/js/noel.js"></script>
<?php endif; ?>
    <script src="assets/js/secret-access.js"></script>
</body>
</html>
