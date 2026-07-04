<?php
require_once '../includes/config.php';
require_once '../includes/header_admin.php';

// Vérifier l'accès admin
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

// Ajouter une affiche
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['affiche']) && isset($_POST['type'])) {
    $type = $_POST['type'] === 'mensuel' ? 'mensuel' : 'annuel';
    $mois = ($type === 'mensuel' && isset($_POST['mois'])) ? intval($_POST['mois']) : 1;
    
    $upload_dir = '../uploads/';
    $file = $_FILES['affiche'];

    if ($file['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($ext, $allowed)) {
            $new_name = uniqid('programme_', true) . '.' . $ext;
            $destination = $upload_dir . $new_name;
            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $stmt = $conn->prepare("INSERT INTO programme (affiche, type, mois) VALUES (?, ?, ?)");
                $stmt->bind_param("ssi", $new_name, $type, $mois);
                $stmt->execute();
                $stmt->close();
                header("Location: programme_gestion.php");
                exit;
            }
        }
    }
}

// Supprimer une affiche
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("SELECT affiche FROM programme WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($filename);
    $stmt->fetch();
    $stmt->close();

    if ($filename && file_exists("../uploads/" . $filename)) {
        unlink("../uploads/" . $filename);
    }

    $stmt = $conn->prepare("DELETE FROM programme WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: programme_gestion.php");
    exit;
}

// Récupérer les affiches séparées
$res_annuel = $conn->query("SELECT * FROM programme WHERE type='annuel' ORDER BY date_ajout DESC");
$res_mensuel = $conn->query("SELECT * FROM programme WHERE type='mensuel' ORDER BY mois ASC");

$mois_noms = [
    1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril',
    5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août',
    9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre'
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Affiches</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body { font-family: Arial, sans-serif; background-color: #fffaf0; padding: 20px; }
        h2 { color: #5c4033; margin-top: 40px; }
        form { background: #fff; padding: 20px; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input[type="file"], select { display: block; margin-top: 10px; width: 100%; padding: 8px; }
        button { margin-top: 15px; padding: 10px 20px; background-color: #5c4033; color: white; border: none; border-radius: 6px; cursor: pointer; }
        button:hover { background-color: #7a5a48; }
        .affiches { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; }
        .affiche-item { background: white; padding: 10px; border-radius: 10px; box-shadow: 0 0 5px rgba(0,0,0,0.1); text-align: center; }
        .affiche-item img { max-width: 100%; border-radius: 6px; height: auto; }
        .affiche-item .mois-label { font-weight: bold; color: #5c4033; margin-top: 5px; }
        .delete { color: red; display: inline-block; margin-top: 10px; text-decoration: none; }
        .delete:hover { text-decoration: underline; }
        #mois-select { display: none; }
    </style>
</head>
<body>
    <h2>Ajouter une affiche</h2>
    <form method="POST" enctype="multipart/form-data">
        <label for="type">Type de programme :</label>
        <select name="type" id="type" required onchange="toggleMoisSelect()">
            <option value="annuel">Programme annuel</option>
            <option value="mensuel">Programme mensuel</option>
        </select>

        <div id="mois-select">
            <label for="mois">Sélectionner le mois :</label>
            <select name="mois" id="mois">
                <?php foreach ($mois_noms as $num => $nom): ?>
                    <option value="<?= $num ?>"><?= $nom ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <input type="file" name="affiche" accept="image/*" required>
        <button type="submit">Téléverser</button>
    </form>

    <h2>Programmes annuels</h2>
    <div class="affiches">
        <?php while ($row = $res_annuel->fetch_assoc()): ?>
            <div class="affiche-item">
                <img src="../uploads/<?= htmlspecialchars($row['affiche']) ?>" alt="Affiche">
                <a href="?delete=<?= $row['id'] ?>" class="delete" onclick="return confirm('Supprimer cette affiche ?')">Supprimer</a>
            </div>
        <?php endwhile; ?>
    </div>

    <h2>Programmes mensuels</h2>
    <div class="affiches">
        <?php while ($row = $res_mensuel->fetch_assoc()): ?>
            <div class="affiche-item">
                <img src="../uploads/<?= htmlspecialchars($row['affiche']) ?>" alt="Affiche">
                <div class="mois-label"><?= $mois_noms[$row['mois']] ?></div>
                <a href="?delete=<?= $row['id'] ?>" class="delete" onclick="return confirm('Supprimer cette affiche ?')">Supprimer</a>
            </div>
        <?php endwhile; ?>
    </div>

    <p><a href="dashboard.php">← Retour au dashboard</a></p>

    <script>
        function toggleMoisSelect() {
            const type = document.getElementById('type').value;
            const moisDiv = document.getElementById('mois-select');
            moisDiv.style.display = (type === 'mensuel') ? 'block' : 'none';
        }
        // Initialiser au chargement
        toggleMoisSelect();
    </script>
</body>
</html>