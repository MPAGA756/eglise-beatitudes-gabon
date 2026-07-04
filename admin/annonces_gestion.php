<?php

require_once '../includes/config.php';
require_once '../includes/header_admin.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = $_POST['titre'];
    $contenu = $_POST['contenu'];
    $date_annonce = $_POST['date_annonce'];
    $photo = '';

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $photo = uniqid() . "." . $ext;
        move_uploaded_file($_FILES['photo']['tmp_name'], '../uploads/' . $photo);
    }

    $stmt = $conn->prepare("INSERT INTO annonces (titre, contenu, photo, date_annonce) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $titre, $contenu, $photo, $date_annonce);
    $stmt->execute();

    $success = "Annonce ajoutée avec succès.";
}

if (isset($_GET['supprimer'])) {
    $id = intval($_GET['supprimer']);
    $conn->query("DELETE FROM annonces WHERE id = $id");
    $success = "Annonce supprimée.";
}

$annonces = $conn->query("SELECT * FROM annonces ORDER BY date_annonce DESC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">


    <title>Gestion des annonces</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
    <h2>Gérer les Annonces</h2>

    <?php if (isset($success)): ?>
        <div class="alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>Titre :</label>
        <input type="text" name="titre" required>

        <label>Date de l'annonce :</label>
        <input type="date" name="date_annonce" required>

        <label>Contenu :</label>
        <textarea name="contenu" rows="4" required></textarea>

        <label>Image (optionnelle) :</label>
        <input type="file" name="photo" accept="image/*">

        <button type="submit">Ajouter</button>
    </form>

    <h3>Annonces existantes :</h3>
    <?php while ($annonce = $annonces->fetch_assoc()): ?>
        <div class="group-card">
            <?php if (!empty($annonce['photo'])): ?>
                <img src="../uploads/<?= htmlspecialchars($annonce['photo']) ?>" alt="Annonce">
            <?php endif; ?>
            <div class="info">
                <h3><?= htmlspecialchars($annonce['titre']) ?></h3>
                <small><em>Annonce du <?= date('d/m/Y', strtotime($annonce['date_annonce'])) ?></em></small>
                <p><?= nl2br(htmlspecialchars($annonce['contenu'])) ?></p>
                <div class="actions">
                    <a href="annonces_gestion.php?supprimer=<?= $annonce['id'] ?>" onclick="return confirm('Supprimer cette annonce ?')">❌ Supprimer</a>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>
</body>
</html>
