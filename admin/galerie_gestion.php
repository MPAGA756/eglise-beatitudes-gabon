<?php
require_once '../includes/config.php';
require_once '../includes/header_admin.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$message = '';

// Supprimer une photo
if (isset($_GET['delete_photo'])) {
    $id = intval($_GET['delete_photo']);
    $stmt = $conn->prepare("SELECT fichier FROM galerie_photos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($fichier);
    if ($stmt->fetch()) {
        $filepath = '../uploads/' . $fichier;
        if (file_exists($filepath)) unlink($filepath);
    }
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM galerie_photos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: galerie_gestion.php");
    exit;
}

// Supprimer une vidéo
if (isset($_GET['delete_video'])) {
    $id = intval($_GET['delete_video']);
    $stmt = $conn->prepare("SELECT fichier FROM galerie_videos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($fichier);
    if ($stmt->fetch()) {
        $filepath = '../uploads/' . $fichier;
        if (file_exists($filepath)) unlink($filepath);
    }
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM galerie_videos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: galerie_gestion.php");
    exit;
}

// Ajouter une photo
if (isset($_POST['submit_photo'])) {
    $titre = trim($_POST['titre_photo']);
    if (!empty($titre) && isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($ext, $allowed)) {
            $fichier = uniqid() . '.' . $ext;
            if (move_uploaded_file($_FILES['photo']['tmp_name'], '../uploads/' . $fichier)) {
                $stmt = $conn->prepare("INSERT INTO galerie_photos (titre, fichier) VALUES (?, ?)");
                $stmt->bind_param("ss", $titre, $fichier);
                $stmt->execute();
            }
        }
    }
}

// Ajouter une vidéo
if (isset($_POST['submit_video'])) {
    $titre = trim($_POST['titre_video']);
    if (!empty($titre) && isset($_FILES['video']) && $_FILES['video']['error'] === 0) {
        $ext = strtolower(pathinfo($_FILES['video']['name'], PATHINFO_EXTENSION));
        $allowed = ['mp4', 'webm', 'mov'];
        if (in_array($ext, $allowed)) {
            $fichier = uniqid() . '.' . $ext;
            if (move_uploaded_file($_FILES['video']['tmp_name'], '../uploads/' . $fichier)) {
                $stmt = $conn->prepare("INSERT INTO galerie_videos (titre, fichier) VALUES (?, ?)");
                $stmt->bind_param("ss", $titre, $fichier);
                $stmt->execute();
            }
        }
    }
}

// Récupérer les médias
$photos = $conn->query("SELECT * FROM galerie_photos ORDER BY date_ajout DESC");
$videos = $conn->query("SELECT * FROM galerie_videos ORDER BY date_ajout DESC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Galerie</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f2f2f2;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: #fff;
            border-radius: 12px;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        form {
            margin-bottom: 40px;
        }

        form input, form button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
        }

        .media-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .media-card {
            background: #fff8f0;
            border-radius: 10px;
            padding: 10px;
            width: 260px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .media-card img, .media-card video {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 6px;
        }

        .media-card h4 {
            margin: 10px 0 5px;
            font-size: 16px;
        }

        .media-card a {
            color: red;
            text-decoration: none;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .media-grid {
                flex-direction: column;
                align-items: center;
            }

            .media-card {
                width: 90%;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Ajouter une Photo</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="text" name="titre_photo" placeholder="Titre de la photo" required>
        <input type="file" name="photo" accept="image/*" required>
        <button type="submit" name="submit_photo">Ajouter la photo</button>
    </form>

    <h2>Ajouter une Vidéo</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="text" name="titre_video" placeholder="Titre de la vidéo" required>
        <input type="file" name="video" accept="video/*" required>
        <button type="submit" name="submit_video">Ajouter la vidéo</button>
    </form>

    <h3>Galerie Photos</h3>
    <div class="media-grid">
        <?php while ($row = $photos->fetch_assoc()): ?>
            <div class="media-card">
                <img src="../uploads/<?= htmlspecialchars($row['fichier']) ?>" alt="photo">
                <h4><?= htmlspecialchars($row['titre']) ?></h4>
                <a href="?delete_photo=<?= $row['id'] ?>" onclick="return confirm('Supprimer cette photo ?')">🗑 Supprimer</a>
            </div>
        <?php endwhile; ?>
    </div>

    <h3>Galerie Vidéos</h3>
    <div class="media-grid">
        <?php while ($row = $videos->fetch_assoc()): ?>
            <div class="media-card">
                <video src="../uploads/<?= htmlspecialchars($row['fichier']) ?>" controls></video>
                <h4><?= htmlspecialchars($row['titre']) ?></h4>
                <a href="?delete_video=<?= $row['id'] ?>" onclick="return confirm('Supprimer cette vidéo ?')">🗑 Supprimer</a>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<p><a href="dashboard.php">⬅ Retour au dashboard</a></p>

</body>
</html>