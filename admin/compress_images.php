<?php
require_once '../includes/config.php';
require_once '../includes/image_compressor.php';
require_once '../includes/header_admin.php';

// Vérifier si l'utilisateur est connecté (ajoutez votre logique d'authentification)
// session_start();
// if (!isset($_SESSION['admin'])) {
//     header('Location: login.php');
//     exit;
// }

$message = '';
$results = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'compress_single':
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = '../uploads/';
                $tempFile = $_FILES['image']['tmp_name'];
                $originalName = $_FILES['image']['name'];
                $fileExtension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                
                // Générer un nom unique
                $newFileName = uniqid() . '_compressed.' . $fileExtension;
                $destinationPath = $uploadDir . $newFileName;
                
                // Paramètres de compression
                $maxWidth = intval($_POST['max_width'] ?? 1920);
                $maxHeight = intval($_POST['max_height'] ?? 1080);
                $quality = intval($_POST['quality'] ?? 75);
                
                $compressor = new ImageCompressor($maxWidth, $maxHeight, $quality);
                $result = $compressor->compressImage($tempFile, $destinationPath);
                
                if ($result['success']) {
                    $message = "✅ Image compressée avec succès ! Réduction: {$result['reduction_percent']}%";
                    $results[] = [
                        'filename' => $newFileName,
                        'result' => $result
                    ];
                } else {
                    $message = "❌ Erreur: " . $result['error'];
                }
            }
            break;
            
        case 'compress_folder':
            $sourceFolder = $_POST['source_folder'] ?? '../uploads/';
            $destinationFolder = $_POST['destination_folder'] ?? '../uploads/compressed/';
            $deleteOriginals = isset($_POST['delete_originals']);
            
            $maxWidth = intval($_POST['max_width'] ?? 1920);
            $maxHeight = intval($_POST['max_height'] ?? 1080);
            $quality = intval($_POST['quality'] ?? 75);
            
            $compressor = new ImageCompressor($maxWidth, $maxHeight, $quality);
            $results = $compressor->compressFolder($sourceFolder, $destinationFolder, $deleteOriginals);
            
            $successCount = count(array_filter($results, function($r) { return $r['success']; }));
            $totalCount = count($results);
            
            $message = "✅ Compression terminée: {$successCount}/{$totalCount} images traitées";
            break;
            
        case 'convert_webp':
            $sourceFolder = $_POST['source_folder'] ?? '../uploads/';
            $quality = intval($_POST['webp_quality'] ?? 80);
            
            $compressor = new ImageCompressor();
            $files = glob($sourceFolder . '/*.{jpg,jpeg,png}', GLOB_BRACE);
            $webpResults = [];
            
            foreach ($files as $file) {
                $result = $compressor->convertToWebP($file, null, $quality);
                $result['filename'] = basename($file);
                $webpResults[] = $result;
            }
            
            $successCount = count(array_filter($webpResults, function($r) { return $r['success']; }));
            $message = "✅ Conversion WebP: {$successCount}/" . count($webpResults) . " images converties";
            $results = $webpResults;
            break;
    }
}

// Lister les images existantes
$uploadDir = '../uploads/';
$existingImages = [];
if (is_dir($uploadDir)) {
    $files = glob($uploadDir . '*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE);
    foreach ($files as $file) {
        $compressor = new ImageCompressor();
        $info = $compressor->getImageInfo($file);
        if ($info['success']) {
            $existingImages[] = [
                'path' => $file,
                'name' => basename($file),
                'info' => $info
            ];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compression d'Images - Administration</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        h1 {
            color: #5c4033;
            text-align: center;
            margin-bottom: 30px;
            font-size: 2.5em;
        }

        .tabs {
            display: flex;
            margin-bottom: 30px;
            border-bottom: 2px solid #eee;
        }

        .tab {
            padding: 15px 25px;
            background: #f8f9fa;
            border: none;
            cursor: pointer;
            font-size: 16px;
            border-radius: 10px 10px 0 0;
            margin-right: 5px;
            transition: all 0.3s ease;
        }

        .tab.active {
            background: #5c4033;
            color: white;
        }

        .tab-content {
            display: none;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .tab-content.active {
            display: block;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #5c4033;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .btn {
            background: #5c4033;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s ease;
        }

        .btn:hover {
            background: #7a5a48;
        }

        .btn-secondary {
            background: #6c757d;
        }

        .btn-secondary:hover {
            background: #545b62;
        }

        .message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .results {
            margin-top: 20px;
        }

        .result-item {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            border-left: 4px solid #5c4033;
        }

        .result-item.success {
            border-left-color: #28a745;
        }

        .result-item.error {
            border-left-color: #dc3545;
        }

        .images-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .image-card {
            background: white;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .image-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .image-info {
            font-size: 14px;
            color: #666;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
        }

        .checkbox-group input[type="checkbox"] {
            width: auto;
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
                margin: 10px;
            }

            .tabs {
                flex-direction: column;
            }

            .tab {
                margin-right: 0;
                margin-bottom: 5px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🗜️ Compression d'Images</h1>

        <?php if ($message): ?>
            <div class="message <?= strpos($message, '❌') !== false ? 'error' : 'success' ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <div class="tabs">
            <button class="tab active" onclick="showTab('single')">Image Unique</button>
            <button class="tab" onclick="showTab('folder')">Dossier Complet</button>
            <button class="tab" onclick="showTab('webp')">Conversion WebP</button>
            <button class="tab" onclick="showTab('existing')">Images Existantes</button>
        </div>

        <!-- Compression d'une image unique -->
        <div id="single" class="tab-content active">
            <h3>Compresser une image</h3>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="compress_single">
                
                <div class="form-group">
                    <label>Sélectionner une image :</label>
                    <input type="file" name="image" accept="image/*" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Largeur max (px) :</label>
                        <input type="number" name="max_width" value="1920" min="100" max="4000">
                    </div>
                    <div class="form-group">
                        <label>Hauteur max (px) :</label>
                        <input type="number" name="max_height" value="1080" min="100" max="4000">
                    </div>
                    <div class="form-group">
                        <label>Qualité (%) :</label>
                        <input type="number" name="quality" value="75" min="10" max="100">
                    </div>
                </div>

                <button type="submit" class="btn">🗜️ Compresser l'image</button>
            </form>
        </div>

        <!-- Compression d'un dossier -->
        <div id="folder" class="tab-content">
            <h3>Compresser un dossier entier</h3>
            <form method="POST">
                <input type="hidden" name="action" value="compress_folder">
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Dossier source :</label>
                        <input type="text" name="source_folder" value="../uploads/" placeholder="../uploads/">
                    </div>
                    <div class="form-group">
                        <label>Dossier destination :</label>
                        <input type="text" name="destination_folder" value="../uploads/compressed/" placeholder="../uploads/compressed/">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Largeur max (px) :</label>
                        <input type="number" name="max_width" value="1920" min="100" max="4000">
                    </div>
                    <div class="form-group">
                        <label>Hauteur max (px) :</label>
                        <input type="number" name="max_height" value="1080" min="100" max="4000">
                    </div>
                    <div class="form-group">
                        <label>Qualité (%) :</label>
                        <input type="number" name="quality" value="75" min="10" max="100">
                    </div>
                </div>

                <div class="checkbox-group">
                    <input type="checkbox" name="delete_originals" id="delete_originals">
                    <label for="delete_originals">⚠️ Supprimer les images originales après compression</label>
                </div>

                <button type="submit" class="btn">🗜️ Compresser le dossier</button>
            </form>
        </div>

        <!-- Conversion WebP -->
        <div id="webp" class="tab-content">
            <h3>Convertir en WebP</h3>
            <form method="POST">
                <input type="hidden" name="action" value="convert_webp">
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Dossier source :</label>
                        <input type="text" name="source_folder" value="../uploads/" placeholder="../uploads/">
                    </div>
                    <div class="form-group">
                        <label>Qualité WebP (%) :</label>
                        <input type="number" name="webp_quality" value="80" min="10" max="100">
                    </div>
                </div>

                <button type="submit" class="btn">🔄 Convertir en WebP</button>
            </form>
        </div>

        <!-- Images existantes -->
        <div id="existing" class="tab-content">
            <h3>Images existantes (<?= count($existingImages) ?>)</h3>
            
            <?php if (!empty($existingImages)): ?>
                <div class="images-grid">
                    <?php foreach ($existingImages as $image): ?>
                        <div class="image-card">
                            <img src="<?= str_replace('../', '', $image['path']) ?>" alt="<?= $image['name'] ?>">
                            <h4><?= $image['name'] ?></h4>
                            <div class="image-info">
                                <p><strong>Dimensions:</strong> <?= $image['info']['width'] ?>x<?= $image['info']['height'] ?>px</p>
                                <p><strong>Taille:</strong> <?= $image['info']['size_formatted'] ?></p>
                                <p><strong>Type:</strong> <?= strtoupper($image['info']['type']) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>Aucune image trouvée dans le dossier uploads/</p>
            <?php endif; ?>
        </div>

        <!-- Résultats -->
        <?php if (!empty($results)): ?>
            <div class="results">
                <h3>Résultats :</h3>
                <?php foreach ($results as $result): ?>
                    <div class="result-item <?= $result['success'] ? 'success' : 'error' ?>">
                        <strong><?= htmlspecialchars($result['filename'] ?? 'Fichier') ?></strong>
                        <?php if ($result['success']): ?>
                            <p>✅ Succès - Réduction: <?= $result['reduction_percent'] ?? 'N/A' ?>%</p>
                            <?php if (isset($result['original_size'])): ?>
                                <p>Taille originale: <?= number_format($result['original_size'] / 1024, 1) ?> KB → 
                                   Taille compressée: <?= number_format($result['compressed_size'] / 1024, 1) ?> KB</p>
                            <?php endif; ?>
                        <?php else: ?>
                            <p>❌ Erreur: <?= htmlspecialchars($result['error']) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function showTab(tabName) {
            // Cacher tous les contenus
            const contents = document.querySelectorAll('.tab-content');
            contents.forEach(content => content.classList.remove('active'));
            
            // Désactiver tous les onglets
            const tabs = document.querySelectorAll('.tab');
            tabs.forEach(tab => tab.classList.remove('active'));
            
            // Activer l'onglet et le contenu sélectionnés
            document.getElementById(tabName).classList.add('active');
            event.target.classList.add('active');
        }
    </script>
</body>
</html>