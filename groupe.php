<?php
require_once 'includes/config.php';
require_once 'includes/check_evenements.php';

// Vérifier que l'ID est présent et numérique
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Groupe invalide.");
}

$id = intval($_GET['id']);

// Requête sécurisée
$stmt = $conn->prepare("SELECT * FROM groupes_priere WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$groupe = $result->fetch_assoc();
$stmt->close();

if (!$groupe) {
    die("Groupe introuvable.");
}

// Le groupe a-t-il des événements à venir ou passés ?
// (requête protégée : si la table n'existe pas encore — migration non
//  exécutée — on n'affiche simplement pas le bouton, sans planter la page)
$nbEvenements = 0;
$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM groupe_evenements WHERE groupe_id = ?");
if ($stmt) {
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $nbEvenements = $stmt->get_result()->fetch_assoc()['total'] ?? 0;
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($groupe['nom']) ?> - Groupe de prière</title>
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
            background-color: #fff5e6;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .group-photo {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        .info {
            text-align: center;
        }
        .info h2 {
            margin: 10px 0;
            color: #444;
        }
        .info p {
            margin: 10px 0;
            font-size: 16px;
            color: #555;
            line-height: 1.5em;
        }
        .buttons {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
            margin-top: 20px;
        }
        .btn {
            text-decoration: none;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            transition: background 0.3s ease;
            display: inline-block;
            text-align: center;
            min-width: 200px;
        }
        .btn-pdf {
            background: #d9534f;
        }
        .btn-pdf:hover {
            background: #c9302c;
        }
        .btn-event {
            background: #5c4033;
        }
        .btn-event:hover {
            background: #3e2b1f;
        }
        .btn-back {
            background: #0066cc;
        }
        .btn-back:hover {
            background: #004999;
        }
    </style>
</head>
<body>
<div class="container">
    <h1><?= htmlspecialchars($groupe['nom']) ?></h1>
    
    <?php if (!empty($groupe['photo'])): ?>
        <img src="uploads/<?= htmlspecialchars($groupe['photo']) ?>" alt="Photo du groupe" class="group-photo">
    <?php endif; ?>
    
    <div class="info">
        <h2>Responsable : <?= htmlspecialchars($groupe['responsable']) ?></h2>
        <p><?= nl2br(htmlspecialchars($groupe['description'])) ?></p>
    </div>
    
    <div class="buttons">
        <?php if (!empty($groupe['fichier_pdf'])): ?>
            <a href="uploads/documents/<?= htmlspecialchars($groupe['fichier_pdf']) ?>" 
               class="btn btn-pdf" 
               target="_blank">
                📄 Voir le document du groupe
            </a>
        <?php endif; ?>

        <?php if ($nbEvenements > 0): ?>
            <a href="x3fg?id=<?= $id ?>" 
               class="btn btn-event">
                🗓️ Voir l'événement
            </a>
        <?php endif; ?>
        
        <a href="n8vd" class="btn btn-back">
            ← Retour aux groupes
        </a>
    </div>
</div>
<?php if ($mode_noel_active): ?>
       <script src="assets/js/noel.js"></script>
   <?php endif; ?>
    <script src="assets/js/secret-access.js"></script>
</body>
</html>