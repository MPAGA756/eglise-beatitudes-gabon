<?php
require_once '../includes/config.php';
require_once '../includes/header_admin.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$message = '';

// --- Supprimer un événement ---
if (isset($_GET['delete_event'])) {
    $eventId = intval($_GET['delete_event']);

    $stmt = $conn->prepare("SELECT image FROM groupe_evenements WHERE id = ?");
    $stmt->bind_param("i", $eventId);
    $stmt->execute();
    $stmt->bind_result($image);
    if ($stmt->fetch() && !empty($image)) {
        $filepath = '../uploads/' . $image;
        if (file_exists($filepath)) unlink($filepath);
    }
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM groupe_evenements WHERE id = ?");
    $stmt->bind_param("i", $eventId);
    $stmt->execute();
    $stmt->close();

    header("Location: groupe_evenements_gestion.php?groupe_id=" . intval($_GET['groupe_id'] ?? 0));
    exit;
}

// --- Ajouter un événement ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_event'])) {
    $groupeId    = intval($_POST['groupe_id']);
    $titre       = trim($_POST['titre']);
    $dateEvt     = trim($_POST['date_evenement']);
    $lieu        = trim($_POST['lieu']);
    $description = trim($_POST['description']);

    if ($groupeId <= 0 || empty($titre) || empty($dateEvt)) {
        $message = "Le groupe, le titre et la date sont obligatoires.";
    } else {
        $image = null;

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            if (!in_array($ext, $allowed)) {
                $message = "Format d'image non autorisé (jpg, jpeg, png, webp uniquement).";
            } elseif ($_FILES['image']['size'] > 3 * 1024 * 1024) {
                $message = "L'image est trop volumineuse (max 3 Mo).";
            } else {
                $image = uniqid('evt_') . '.' . $ext;
                if (!move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $image)) {
                    $message = "Erreur lors de l'envoi de l'image.";
                    $image = null;
                }
            }
        }

        if (!$message) {
            $stmt = $conn->prepare("INSERT INTO groupe_evenements (groupe_id, titre, date_evenement, lieu, description, image) VALUES (?, ?, ?, ?, ?, ?)");
            if (!$stmt) {
                $message = "La table 'groupe_evenements' n'existe pas encore. Exécute d'abord migrations/001_groupe_evenements.sql sur la base de données.";
            } else {
                $stmt->bind_param("isssss", $groupeId, $titre, $dateEvt, $lieu, $description, $image);
                if ($stmt->execute()) {
                    $message = "Événement ajouté avec succès.";
                } else {
                    $message = "Erreur lors de l'enregistrement de l'événement.";
                }
                $stmt->close();
            }
        }
    }
}

// --- Récupérer la liste des groupes (pour le sélecteur) ---
$groupes = $conn->query("SELECT id, nom FROM groupes_priere ORDER BY nom ASC")->fetch_all(MYSQLI_ASSOC);

// --- Groupe actuellement sélectionné (filtre d'affichage) ---
$groupeSelectionne = isset($_GET['groupe_id']) ? intval($_GET['groupe_id']) : ($groupes[0]['id'] ?? 0);

// --- Événements du groupe sélectionné ---
$evenements = [];
$tableManquante = false;
if ($groupeSelectionne > 0) {
    $stmt = $conn->prepare("SELECT * FROM groupe_evenements WHERE groupe_id = ? ORDER BY date_evenement DESC");
    if ($stmt) {
        $stmt->bind_param("i", $groupeSelectionne);
        $stmt->execute();
        $evenements = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    } else {
        $tableManquante = true;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Événements de Groupe</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f2f2f2;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        h2 { text-align: center; color: #5c4033; margin-bottom: 6px; }
        .subtitle { text-align: center; color: #777; margin-bottom: 25px; }
        .message {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .group-selector {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: center;
            margin-bottom: 30px;
        }
        .group-selector a {
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 20px;
            background: #f0eae3;
            color: #5c4033;
            font-size: 14px;
        }
        .group-selector a.active {
            background: #5c4033;
            color: white;
            font-weight: bold;
        }
        form.add-form {
            background: #fff8f0;
            border: 1px solid #eee;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
        }
        form.add-form label {
            display: block;
            margin-top: 12px;
            margin-bottom: 4px;
            font-size: 14px;
            color: #555;
        }
        form.add-form input,
        form.add-form textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }
        form.add-form button {
            margin-top: 16px;
            background: #5c4033;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
        }
        form.add-form button:hover { background: #3e2b1f; }

        .event-list { display: flex; flex-direction: column; gap: 14px; }
        .event-row {
            display: flex;
            gap: 14px;
            align-items: center;
            background: #fafafa;
            border-radius: 10px;
            padding: 12px;
        }
        .event-row img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
            flex-shrink: 0;
        }
        .event-row .ev-info { flex: 1; }
        .event-row .ev-title { font-weight: bold; color: #333; }
        .event-row .ev-meta { font-size: 13px; color: #777; }
        .event-row a.delete {
            color: #c9302c;
            text-decoration: none;
            font-size: 13px;
            white-space: nowrap;
        }
        .empty { text-align: center; color: #999; padding: 20px; }
        .back-link { text-align: center; margin-top: 30px; }
        .back-link a { color: #0066cc; text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <h2>🗓️ Gestion des Événements de Groupe</h2>
    <p class="subtitle">Ajoute des événements liés à une Réalité d'Alliance — ils apparaîtront sur le bouton "Voir l'événement" de la page du groupe.</p>

    <?php if ($message): ?>
        <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($tableManquante): ?>
        <div class="message" style="background:#fff3cd;color:#856404;">
            ⚠️ La table <code>groupe_evenements</code> n'existe pas encore dans la base de données.
            Exécute le script <code>migrations/001_groupe_evenements.sql</code> avant de continuer.
        </div>
    <?php endif; ?>

    <div class="group-selector">
        <?php foreach ($groupes as $g): ?>
            <a href="?groupe_id=<?= $g['id'] ?>" class="<?= $g['id'] == $groupeSelectionne ? 'active' : '' ?>">
                <?= htmlspecialchars($g['nom']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <form class="add-form" method="post" enctype="multipart/form-data">
        <input type="hidden" name="groupe_id" value="<?= $groupeSelectionne ?>">

        <label>Titre de l'événement</label>
        <input type="text" name="titre" placeholder="Ex : Retraite spirituelle annuelle" required>

        <label>Date</label>
        <input type="date" name="date_evenement" required>

        <label>Lieu</label>
        <input type="text" name="lieu" placeholder="Ex : Maison des Béatitudes, Libreville">

        <label>Description</label>
        <textarea name="description" rows="3" placeholder="Détails de l'événement..."></textarea>

        <label>Image / Affiche (optionnelle)</label>
        <input type="file" name="image" accept="image/*">

        <button type="submit" name="submit_event">➕ Ajouter l'événement</button>
    </form>

    <h3>Événements existants</h3>
    <div class="event-list">
        <?php if (empty($evenements)): ?>
            <div class="empty">Aucun événement pour ce groupe pour le moment.</div>
        <?php else: ?>
            <?php foreach ($evenements as $ev): ?>
                <div class="event-row">
                    <?php if (!empty($ev['image'])): ?>
                        <img src="../uploads/<?= htmlspecialchars($ev['image']) ?>" alt="">
                    <?php endif; ?>
                    <div class="ev-info">
                        <div class="ev-title"><?= htmlspecialchars($ev['titre']) ?></div>
                        <div class="ev-meta">
                            📅 <?= date('d/m/Y', strtotime($ev['date_evenement'])) ?>
                            <?= !empty($ev['lieu']) ? ' · 📍 ' . htmlspecialchars($ev['lieu']) : '' ?>
                        </div>
                    </div>
                    <a class="delete" href="?delete_event=<?= $ev['id'] ?>&groupe_id=<?= $groupeSelectionne ?>"
                       onclick="return confirm('Supprimer cet événement ?')">🗑 Supprimer</a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="back-link">
        <a href="dashboard.php">← Retour au dashboard</a>
    </div>
</div>

</body>
</html>
