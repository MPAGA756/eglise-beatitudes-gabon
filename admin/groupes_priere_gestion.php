<?php
require_once '../includes/config.php';
require_once '../includes/header_admin.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$message = '';

// --- Mise à jour d'un groupe ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $nom = trim($_POST['nom']);
    $responsable = trim($_POST['responsable']);
    $description = trim($_POST['description']);

    if (empty($nom) || empty($responsable) || empty($description)) {
        $message = "Tous les champs sont obligatoires pour le groupe $id.";
    } else {
        $photo = null;
        $fichier_pdf = null;

        // Gestion de l'upload de la photo
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['photo']['tmp_name'];
            $fileName = basename($_FILES['photo']['name']);
            $fileSize = $_FILES['photo']['size'];
            $fileType = mime_content_type($fileTmpPath);

            $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
            if (!in_array($fileType, $allowedTypes)) {
                $message = "Seules les images JPEG, JPG et PNG sont autorisées.";
            } elseif ($fileSize > 2 * 1024 * 1024) {
                $message = "Le fichier image est trop volumineux (max 2 Mo).";
            } else {
                $photo = time() . '_' . $fileName;
                if (!move_uploaded_file($fileTmpPath, '../uploads/' . $photo)) {
                    $message = "Erreur lors du déplacement de l'image.";
                    $photo = null;
                }
            }
        }

        // Gestion de l'upload du fichier PDF/Word
        if (isset($_FILES['fichier_pdf']) && $_FILES['fichier_pdf']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['fichier_pdf']['tmp_name'];
            $fileName = basename($_FILES['fichier_pdf']['name']);
            $fileSize = $_FILES['fichier_pdf']['size'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            $allowedExtensions = ['pdf', 'doc', 'docx'];
            if (!in_array($fileExtension, $allowedExtensions)) {
                $message = "Seuls les fichiers PDF, DOC et DOCX sont autorisés.";
            } elseif ($fileSize > 5 * 1024 * 1024) {
                $message = "Le fichier PDF/Word est trop volumineux (max 5 Mo).";
            } else {
                $fichier_pdf = time() . '_' . $fileName;
                if (!move_uploaded_file($fileTmpPath, '../uploads/documents/' . $fichier_pdf)) {
                    $message = "Erreur lors du déplacement du fichier PDF/Word.";
                    $fichier_pdf = null;
                }
            }
        }

        if (!$message) {
            // Construction de la requête selon les fichiers uploadés
            if ($photo && $fichier_pdf) {
                $stmt = $conn->prepare("UPDATE groupes_priere SET nom=?, responsable=?, description=?, photo=?, fichier_pdf=? WHERE id=?");
                $stmt->bind_param("sssssi", $nom, $responsable, $description, $photo, $fichier_pdf, $id);
            } elseif ($photo) {
                $stmt = $conn->prepare("UPDATE groupes_priere SET nom=?, responsable=?, description=?, photo=? WHERE id=?");
                $stmt->bind_param("ssssi", $nom, $responsable, $description, $photo, $id);
            } elseif ($fichier_pdf) {
                $stmt = $conn->prepare("UPDATE groupes_priere SET nom=?, responsable=?, description=?, fichier_pdf=? WHERE id=?");
                $stmt->bind_param("ssssi", $nom, $responsable, $description, $fichier_pdf, $id);
            } else {
                $stmt = $conn->prepare("UPDATE groupes_priere SET nom=?, responsable=?, description=? WHERE id=?");
                $stmt->bind_param("sssi", $nom, $responsable, $description, $id);
            }
            
            if ($stmt->execute()) {
                $message = "Groupe $id mis à jour avec succès.";
            } else {
                $message = "Erreur lors de la mise à jour.";
            }
            $stmt->close();
        }
    }
}

// --- Récupération des 8 groupes ---
$groupes = [];
$res = $conn->query("SELECT * FROM groupes_priere ORDER BY id ASC");
while ($row = $res->fetch_assoc()) {
    $groupes[$row['id']] = $row;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des groupes de prière</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f2f2f2;
            margin: 0;
            padding: 20px;
        }
        h2 { text-align: center; color: #333; }
        .message { text-align: center; color: green; font-weight: bold; margin: 20px 0; }
        .group-list { display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; }
        form {
            background: #fff;
            width: 320px;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        form h3 { margin-top: 0; color: #0066cc; }
        input, textarea {
            width: 100%; padding: 8px; margin-top: 8px; margin-bottom: 12px;
            border: 1px solid #ccc; border-radius: 6px;
        }
        button {
            background-color: #0066cc; color: white; padding: 8px 14px;
            border: none; border-radius: 6px; cursor: pointer;
        }
        img { max-width: 100%; height: auto; margin-bottom: 10px; border-radius: 6px; }
        .file-info {
            background: #e8f4fd;
            padding: 8px;
            margin-bottom: 10px;
            border-radius: 6px;
            font-size: 13px;
        }
        .file-info a {
            color: #0066cc;
            text-decoration: none;
        }
    </style>
</head>
<body>

<h2>Gestion des Groupes de Prière</h2>

<?php if (!empty($message)) : ?>
    <div class="message"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<div class="group-list">
    <?php for ($i=1; $i<=8; $i++): 
        $g = $groupes[$i] ?? ['nom'=>'','responsable'=>'','description'=>'','photo'=>null,'fichier_pdf'=>null]; ?>
        <form method="post" enctype="multipart/form-data">
            <h3>Groupe <?= $i ?></h3>
            
            <?php if ($g['photo']): ?>
                <img src="../uploads/<?= htmlspecialchars($g['photo']) ?>" alt="photo groupe">
            <?php endif; ?>
            
            <?php if ($g['fichier_pdf']): ?>
                <div class="file-info">
                    📄 Fichier actuel: <a href="../uploads/documents/<?= htmlspecialchars($g['fichier_pdf']) ?>" target="_blank"><?= htmlspecialchars($g['fichier_pdf']) ?></a>
                </div>
            <?php endif; ?>
            
            <input type="hidden" name="id" value="<?= $i ?>">
            
            <label>Nom</label>
            <input type="text" name="nom" value="<?= htmlspecialchars($g['nom']) ?>" required>
            
            <label>Responsable</label>
            <input type="text" name="responsable" value="<?= htmlspecialchars($g['responsable']) ?>" required>
            
            <label>Description</label>
            <textarea name="description" rows="3" required><?= htmlspecialchars($g['description']) ?></textarea>
            
            <label>Photo (optionnelle)</label>
            <input type="file" name="photo">
            
            <label>Document PDF/Word (optionnel)</label>
            <input type="file" name="fichier_pdf" accept=".pdf,.doc,.docx">
            
            <button type="submit">Enregistrer</button>
        </form>
    <?php endfor; ?>
</div>

<p style="text-align:center;"><a href="dashboard.php">Retour au dashboard</a></p>

</body>
</html>