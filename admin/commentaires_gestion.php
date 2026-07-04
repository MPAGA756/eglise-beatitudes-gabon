<?php

require_once '../includes/config.php';
require_once '../includes/header_admin.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$comments = $conn->query("SELECT * FROM commentaires ORDER BY date_ajout DESC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Commentaires - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <h2>Commentaires reçus</h2>

    <?php if ($comments->num_rows > 0): ?>
        <?php while ($c = $comments->fetch_assoc()): ?>
            <div style="background:#fffaf0; padding:10px; margin-bottom:10px; border-radius:8px;">
                <strong><?= htmlspecialchars($c['nom']) ?></strong>
                <em><?= htmlspecialchars($c['date_ajout']) ?></em><br>
                <?= nl2br(htmlspecialchars($c['message'])) ?>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>Aucun commentaire pour le moment.</p>
    <?php endif; ?>

    <p><a href="dashboard.php">← Retour au dashboard</a></p>
</body>
</html>