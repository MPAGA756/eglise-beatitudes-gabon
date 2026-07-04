<?php

require_once '../includes/config.php';
require_once '../includes/header_admin.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$message = "";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: groupes_gestion.php');
    exit;
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM groupe_prieres WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$groupe = $result->fetch_assoc();

if (!$groupe) {
    echo "Groupe introuvable.";
    exit;
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = htmlspecialchars(trim($_POST['nom']));
    $responsable = htmlspecialchars(trim($_POST['responsable']));
    $description = htmlspecialchars(trim($_POST['description']));

    $photo = $groupe['photo'];
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $photo = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['photo']['tmp_name'], '../uploads/' . $photo);
        }
    }

    $stmt = $conn->prepare("UPDATE groupe_prieres SET nom=?, responsable=?, description=?, photo=? WHERE id=?");
    $stmt->bind_param("ssssi", $nom, $responsable, $description, $photo, $id);
    $stmt->execute();

    header("Location: groupes_gestion.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un groupe</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Modifier le groupe</h2>

        <form method="POST" enctype="multipart/form-data">
            <label>Nom du groupe :</label>
            <input type="text" name="nom" value="<?= htmlspecialchars($groupe['nom']) ?>" required>

            <label>Responsable :</label>
            <input type="text" name="responsable" value="<?= htmlspecialchars($groupe['responsable']) ?>" required>

            <label>Description :</label>
            <textarea name="description" rows="4" required><?= htmlspecialchars($groupe['description']) ?></textarea>

            <label>Photo actuelle :</label><br>
            <?php if (!empty($groupe['photo'])): ?>
                <img src="../uploads/<?= htmlspecialchars($groupe['photo']) ?>" style="max-width: 100px;">
            <?php else: ?>
                <p>Aucune photo</p>
            <?php endif; ?>

            <label>Changer la photo :</label>
            <input type="file" name="photo" accept="image/*">

            <button type="submit">Enregistrer</button>
        </form>
    </div>
</body>
</html>