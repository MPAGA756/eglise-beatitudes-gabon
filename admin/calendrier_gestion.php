
<?php

include '../includes/config.php';
require_once '../includes/header_admin.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
$message = "";

// Traitement de l'enregistrement du lien
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lien = trim($_POST['lien']);

    // Supprimer l'ancien lien (si on veut toujours un seul lien)
    $conn->query("DELETE FROM programme_liturgique");

    $stmt = $conn->prepare("INSERT INTO programme_liturgique (lien) VALUES (?)");
    $stmt->bind_param("s", $lien);
    $stmt->execute();
    $stmt->close();

    $message = "Le lien a été enregistré avec succès.";
}

// Récupération du lien existant
$result = $conn->query("SELECT lien FROM programme_liturgique ORDER BY id DESC LIMIT 1");
$row = $result->fetch_assoc();
$lien_actuel = $row ? $row['lien'] : '';
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Gestion - Programme Liturgique</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <h2>Programme Liturgique</h2>

    <?php if ($message): ?>
        <p style="color: green;"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST">
        <label for="lien">Lien du calendrier liturgique :</label><br>
        <input type="text" name="lien" id="lien" value="<?= htmlspecialchars($lien_actuel) ?>" style="width: 70%;" required><br><br>
        <button type="submit">Enregistrer le lien</button>
    </form>
     <p><a href="dashboard.php">Retour au dashboard</a></p>
</body>
</html>