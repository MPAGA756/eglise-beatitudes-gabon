<?php
require_once '../includes/config.php';
require_once '../includes/header_admin.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$message = '';

// Activer/Désactiver le Mode Noël
if (isset($_POST['toggle_noel'])) {
    $current = $conn->query("SELECT valeur FROM parametres_site WHERE cle='mode_noel'")->fetch_assoc()['valeur'];
    $new_value = $current == '1' ? '0' : '1';
    $stmt = $conn->prepare("UPDATE parametres_site SET valeur=? WHERE cle='mode_noel'");
    $stmt->bind_param("s", $new_value);
    $stmt->execute();
    $message = $new_value == '1' ? "Mode Noël activé ! 🎄" : "Mode Noël désactivé.";
}

// Activer/Désactiver le Mode Pâques
if (isset($_POST['toggle_paques'])) {
    $current = $conn->query("SELECT valeur FROM parametres_site WHERE cle='mode_paques'")->fetch_assoc()['valeur'];
    $new_value = $current == '1' ? '0' : '1';
    $stmt = $conn->prepare("UPDATE parametres_site SET valeur=? WHERE cle='mode_paques'");
    $stmt->bind_param("s", $new_value);
    $stmt->execute();
    $message = $new_value == '1' ? "Mode Pâques activé ! 🐣" : "Mode Pâques désactivé.";
}

// Récupérer l'état actuel des modes
$mode_noel = $conn->query("SELECT valeur FROM parametres_site WHERE cle='mode_noel'")->fetch_assoc()['valeur'] ?? '0';
$mode_paques = $conn->query("SELECT valeur FROM parametres_site WHERE cle='mode_paques'")->fetch_assoc()['valeur'] ?? '0';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Événements</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 40px;
        }

        .message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .event-card {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .event-card.noel {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            color: white;
        }

        .event-card.paques {
            background: linear-gradient(135deg, #ffeaa7 0%, #fdcb6e 100%);
        }

        .event-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .event-icon {
            font-size: 3em;
        }

        .event-info h3 {
            margin: 0 0 5px 0;
            font-size: 1.5em;
        }

        .event-status {
            font-size: 0.9em;
            opacity: 0.9;
        }

        .toggle-form {
            margin-top: 15px;
        }

        .toggle-btn {
            width: 100%;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .toggle-btn.activate {
            background: #27ae60;
            color: white;
        }

        .toggle-btn.activate:hover {
            background: #229954;
        }

        .toggle-btn.deactivate {
            background: #e74c3c;
            color: white;
        }

        .toggle-btn.deactivate:hover {
            background: #c0392b;
        }

        .back-link {
            text-align: center;
            margin-top: 30px;
        }

        .back-link a {
            color: #0066cc;
            text-decoration: none;
            font-size: 16px;
        }

        .feature-list {
            margin-top: 15px;
            padding-left: 20px;
        }

        .feature-list li {
            margin: 8px 0;
            font-size: 0.95em;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>🎉 Gestion des Événements</h2>
    <p class="subtitle">Activez ou désactivez les modes festifs sur le site visiteurs</p>

    <?php if ($message): ?>
        <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <!-- MODE NOËL -->
    <div class="event-card noel">
        <div class="event-header">
            <div class="event-icon">🎄</div>
            <div class="event-info">
                <h3>Mode Noël</h3>
                <div class="event-status">
                    <?php if ($mode_noel == '1'): ?>
                        ✅ Actuellement <strong>ACTIVÉ</strong>
                    <?php else: ?>
                        ⭕ Actuellement <strong>DÉSACTIVÉ</strong>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <ul class="feature-list">
            <li>❄️ Flocons de neige animés qui tombent</li>
            <li>🏔️ Accumulation de neige sur les boutons et éléments</li>
            <li>🎵 Musique de Noël à l'arrivée sur le site</li>
        </ul>

        <form method="post" class="toggle-form">
            <?php if ($mode_noel == '1'): ?>
                <button type="submit" name="toggle_noel" class="toggle-btn deactivate">
                    ❌ Désactiver le Mode Noël
                </button>
            <?php else: ?>
                <button type="submit" name="toggle_noel" class="toggle-btn activate">
                    ✅ Activer le Mode Noël
                </button>
            <?php endif; ?>
        </form>
    </div>

    <!-- MODE PÂQUES (pour plus tard) -->
    <div class="event-card paques">
        <div class="event-header">
            <div class="event-icon">🐣</div>
            <div class="event-info">
                <h3>Mode Pâques</h3>
                <div class="event-status">
                    <?php if ($mode_paques == '1'): ?>
                        ✅ Actuellement <strong>ACTIVÉ</strong>
                    <?php else: ?>
                        ⭕ Actuellement <strong>DÉSACTIVÉ</strong>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <ul class="feature-list">
            <li>🌸 Décorations de Pâques</li>
            <li>🐰 Animations festives</li>
            <li>🎶 Musique de Pâques (À venir)</li>
        </ul>

        <form method="post" class="toggle-form">
            <?php if ($mode_paques == '1'): ?>
                <button type="submit" name="toggle_paques" class="toggle-btn deactivate">
                    ❌ Désactiver le Mode Pâques
                </button>
            <?php else: ?>
                <button type="submit" name="toggle_paques" class="toggle-btn activate">
                    ✅ Activer le Mode Pâques
                </button>
            <?php endif; ?>
        </form>
    </div>

    <div class="back-link">
        <a href="dashboard.php">← Retour au dashboard</a>
    </div>
</div>

</body>
</html>