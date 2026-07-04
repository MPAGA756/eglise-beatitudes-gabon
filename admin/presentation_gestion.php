<?php
require_once '../includes/config.php';
require_once '../includes/header_admin.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

// Message de retour
$msg = '';
$error = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $texte = trim($_POST['texte']);
    $image = null;

    // Gestion upload image
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/';
        $tmpName = $_FILES['image']['tmp_name'];
        $originalName = basename($_FILES['image']['name']);
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($ext, $allowed)) {
            $error = "Format d'image non autorisé. Utilisez JPG, PNG, GIF ou WEBP.";
        } else {
            $filename = 'presentation_' . time() . '.' . $ext;
            $targetFile = $uploadDir . $filename;

            // Créer le dossier s'il n'existe pas
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Déplacer le fichier uploadé
            if (move_uploaded_file($tmpName, $targetFile)) {
                $image = $filename;
            } else {
                $error = "Erreur lors de l'upload de l'image.";
            }
        }
    }

    if (!$error) {
        // Vérifier s'il existe une présentation
        $result = $conn->query("SELECT id, image FROM presentation LIMIT 1");
        
        if ($result->num_rows > 0) {
            // PRÉSENTATION EXISTE → UPDATE
            $existing = $result->fetch_assoc();
            $existing_id = $existing['id'];
            $old_image = $existing['image'];

            if ($image) {
                // Supprimer l'ancienne image si une nouvelle est uploadée
                if ($old_image && file_exists("../uploads/" . $old_image)) {
                    unlink("../uploads/" . $old_image);
                }
                
                $stmt = $conn->prepare("UPDATE presentation SET titre = ?, texte = ?, image = ?, date_modification = NOW() WHERE id = ?");
                $stmt->bind_param("sssi", $titre, $texte, $image, $existing_id);
            } else {
                $stmt = $conn->prepare("UPDATE presentation SET titre = ?, texte = ?, date_modification = NOW() WHERE id = ?");
                $stmt->bind_param("ssi", $titre, $texte, $existing_id);
            }

            if ($stmt->execute()) {
                $msg = "✅ Présentation mise à jour avec succès !";
            } else {
                $error = "❌ Erreur lors de la mise à jour : " . $stmt->error;
            }
            $stmt->close();

        } else {
            // PRÉSENTATION N'EXISTE PAS → INSERT
            $stmt = $conn->prepare("INSERT INTO presentation (titre, texte, image) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $titre, $texte, $image);

            if ($stmt->execute()) {
                $msg = "✅ Présentation créée avec succès !";
            } else {
                $error = "❌ Erreur lors de la création : " . $stmt->error;
            }
            $stmt->close();
        }
    }
}

// Charger la présentation existante
$result = $conn->query("SELECT * FROM presentation LIMIT 1");
$presentation = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Présentation - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fffaf0;
            padding: 70px;
        }
        h2 {
            color: #5c4033;
            margin-bottom: 20px;
        }
        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 6px;
            font-weight: bold;
        }
        .message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        form {
            background: white;
            padding: 120px;
            border-radius: 10px;
            max-width: 800px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #5c4033;
            font-weight: bold;
        }
        input[type="text"], textarea {
            width: 100%;
            padding: 10px;
            border: 2px solid #d4a574;
            border-radius: 6px;
            font-size: 14px;
            margin-bottom: 20px;
        }
        textarea {
            resize: vertical;
            font-family: Arial, sans-serif;
        }
        input[type="file"] {
            margin-bottom: 20px;
        }
        .current-image {
            margin: 10px 0 20px 0;
            padding: 10px;
            background-color: #f9f9f9;
            border-radius: 6px;
            border-left: 4px solid #5c4033;
        }
        .current-image img {
            max-width: 300px;
            border-radius: 6px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        button {
            padding: 12px 30px;
            background-color: #5c4033;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #7a5a48;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #5c4033;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h2>📝 Modifier la présentation de la Cté des Beatitudes du Gabon</h2>
    
    <?php if ($msg): ?>
        <div class="message success"><?= $msg ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="message error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label for="titre">Titre :</label>
        <input type="text" id="titre" name="titre" required value="<?= htmlspecialchars($presentation['titre'] ?? '') ?>">

        <label for="texte">Texte :</label>
        <textarea id="texte" name="texte" rows="10" required><?= htmlspecialchars($presentation['texte'] ?? '') ?></textarea>

        <label for="image">Image (optionnelle) :</label>
        <?php if (!empty($presentation['image'])): ?>
            <div class="current-image">
                <strong>Image actuelle :</strong><br>
                <img src="../uploads/<?= htmlspecialchars($presentation['image']) ?>" alt="Image présentation">
            </div>
        <?php endif; ?>
        <input type="file" id="image" name="image" accept="image/*">
        <small style="color: #666; display: block; margin-top: -15px; margin-bottom: 20px;">
            Formats acceptés : JPG, PNG, GIF, WEBP
        </small>

        <button type="submit">💾 Enregistrer les modifications</button>
    </form>

    <a href="dashboard.php" class="back-link">← Retour au dashboard</a>
</body>
</html>