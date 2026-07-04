<?php
require_once 'includes/config.php';
require_once 'includes/check_evenements.php';

// Sélection des photos
$photos = $conn->prepare("SELECT * FROM galerie_photos ORDER BY date_ajout DESC");
$photos->execute();
$result_photos = $photos->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galerie Photos</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: papayawhip;
            margin: 0;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            padding: 30px 20px;
            background:  #fff5e6;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .header h1 {
            color: #333;
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .header .back-btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 25px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 80%);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            transition: transform 0.3s ease;
        }

        .header .back-btn:hover {
            transform: scale(1.05);
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        .photo-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }

        .photo-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .photo-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            display: block;
        }

        .photo-info {
            padding: 15px;
        }

        .photo-info h3 {
            color: #333;
            font-size: 1.1em;
            margin-bottom: 8px;
        }

        .download-btn {
            display: inline-block;
            padding: 8px 15px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 0.9em;
            transition: background 0.3s ease;
            margin-top: 5px;
        }

        .download-btn:hover {
            background: #5568d3;
        }

        /* Modal pour zoom */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.95);
            padding: 20px;
        }

        .modal-content {
            margin: auto;
            display: block;
            max-width: 90%;
            max-height: 90vh;
            object-fit: contain;
            animation: zoom 0.3s;
        }

        @keyframes zoom {
            from {transform: scale(0.7)}
            to {transform: scale(1)}
        }

        .close {
            position: absolute;
            top: 20px;
            right: 40px;
            color: white;
            font-size: 50px;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.3s;
        }

        .close:hover {
            color: #f44336;
        }

        .modal-title {
            text-align: center;
            color: white;
            font-size: 1.5em;
            margin-top: 10px;
        }

        @media (max-width: 768px) {
            .gallery-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                gap: 15px;
            }

            .header h1 {
                font-size: 1.8em;
            }

            .photo-card img {
                height: 200px;
            }
        }
    </style>
</head>
<body>

<div class="header">
    <h1>📷 Galerie Photos</h1>
    <a href="f2rp" class="back-btn">← Retour à la galerie</a>
</div>

<div class="gallery-grid">
    <?php while ($photo = $result_photos->fetch_assoc()): ?>
        <div class="photo-card" onclick="openModal('<?= htmlspecialchars($photo['fichier']) ?>', '<?= htmlspecialchars($photo['titre']) ?>')">
            <img src="uploads/<?= htmlspecialchars($photo['fichier']) ?>" alt="<?= htmlspecialchars($photo['titre']) ?>">
            <div class="photo-info">
                <h3><?= htmlspecialchars($photo['titre']) ?></h3>
                <a>
                   
                </a>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<!-- Modal pour zoom -->
<div id="photoModal" class="modal" onclick="closeModal()">
    <span class="close" onclick="closeModal()">&times;</span>
    <img class="modal-content" id="modalImg">
    <div class="modal-title" id="modalTitle"></div>
</div>

<script>
    function openModal(fichier, titre) {
        document.getElementById('photoModal').style.display = "block";
        document.getElementById('modalImg').src = "uploads/" + fichier;
        document.getElementById('modalTitle').textContent = titre;
    }

    function closeModal() {
        document.getElementById('photoModal').style.display = "none";
    }

    // Fermer avec la touche Échap
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
        }
    });
</script>
<?php if ($mode_noel_active): ?>
       <script src="assets/js/noel.js"></script>
   <?php endif; ?>
    <script src="assets/js/secret-access.js"></script>
</body>
</html>