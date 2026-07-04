<?php
require_once 'includes/config.php';
require_once 'includes/check_evenements.php';

// Compter le nombre de photos et vidéos
$count_photos = $conn->query("SELECT COUNT(*) as total FROM galerie_photos")->fetch_assoc()['total'];
$count_videos = $conn->query("SELECT COUNT(*) as total FROM galerie_videos")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galerie - Photos & Vidéos</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: papayawhip;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 20px;
            background-color: #fff5e6;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #333;
        }

        .para {
            text-align: center;
            font-family: serif;
            margin-top: 15px;
            color: black;
        }

        .gallery-options {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            margin-top: 40px;
        }

        .option-card {
            background: white;
            border-radius: 12px;
            width: 280px;
            padding: 30px 20px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-decoration: none;
            color: inherit;
            transition: transform 0.3s ease;
            text-align: center;
        }

        .option-card:hover {
            transform: scale(1.03);
        }

        .icon {
            font-size: 3em;
            margin-bottom: 15px;
        }

        .option-card h2 {
            color: #333;
            font-size: 1.5em;
            margin-bottom: 10px;
        }

        .count {
            color: #0066cc;
            font-size: 1em;
            font-weight: 600;
            margin-top: 8px;
        }

        @media (max-width: 768px) {
            .gallery-options {
                flex-direction: column;
                align-items: center;
            }
        }
         
        .description {
            color: #666;
            font-size: 0.95em;
            margin-top: 10px;
            line-height: 1.6;
        } 

    </style>
</head>
<body>

<div class="container">
    <h1>Notre Galerie📔</h1>
</div>

<div class="para">
    <p>Découvrez nos moments en images et en vidéos</p>
</div>

<div class="gallery-options">
    <a href="w5bn" class="option-card">
        <div class="icon">📷</div>
        <h2>Photos</h2>
        <p class="count"><?= $count_photos ?> photo<?= $count_photos > 1 ? 's' : '' ?></p>
        <p class="description">Explorez notre collection de photographies capturant nos moments précieux</p>
    </a>

    <a href="t7qs" class="option-card">
        <div class="icon">🎬</div>
        <h2>Vidéos</h2>
        <p class="count"><?= $count_videos ?> vidéo<?= $count_videos > 1 ? 's' : '' ?></p>
        <p class="description">Visionnez nos vidéos retraçant nos événements et célébrations</p>
    </a>
</div>
<?php if ($mode_noel_active): ?>
       <script src="assets/js/noel.js"></script>
   <?php endif; ?>
    <script src="assets/js/secret-access.js"></script>
</body>
</html>