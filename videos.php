<?php
require_once 'includes/config.php';
require_once 'includes/check_evenements.php';

// Sélection des vidéos
$videos = $conn->prepare("SELECT * FROM galerie_videos ORDER BY date_ajout DESC");
$videos->execute();
$result_videos = $videos->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galerie Vidéos</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #000;
            overflow: hidden;
        }

        /* En-tête fixe */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            text-align: center;
            padding: 15px 20px;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(10px);
        }

        .header h1 {
            color: white;
            font-size: 1.5em;
            margin-bottom: 10px;
        }

        .header .back-btn {
            display: inline-block;
            padding: 8px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-size: 0.9em;
            transition: transform 0.3s ease;
        }

        .header .back-btn:hover {
            transform: scale(1.05);
        }

        /* Container des vidéos style TikTok */
        .video-container {
            height: 100vh;
            overflow-y: scroll;
            scroll-snap-type: y mandatory;
            -webkit-overflow-scrolling: touch;
        }

        .video-item {
            height: 100vh;
            width: 100%;
            position: relative;
            scroll-snap-align: start;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #000;
        }

        .video-item video {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        /* Overlay avec infos */
        .video-overlay {
            position: absolute;
            bottom: 100px;
            right: 20px;
            color: white;
            text-align: center;
            z-index: 10;
        }

        .video-overlay h3 {
            font-size: 16px;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.7);
            max-width: 200px;
        }

        /* Bouton Like */
        .like-btn {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            border-radius: 50px;
            padding: 12px 20px;
            color: white;
            font-size: 16px;
            cursor: pointer;
            backdrop-filter: blur(10px);
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .like-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.1);
        }

        .like-btn.liked .heart {
            color: #ff0050;
            animation: heartBeat 0.3s;
        }

        @keyframes heartBeat {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.3); }
        }

        .heart {
            font-size: 24px;
            transition: all 0.3s;
        }

        .like-count {
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .header h1 {
                font-size: 1.2em;
            }

            .video-overlay {
                bottom: 80px;
                right: 15px;
            }

            .video-overlay h3 {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

<div class="header">
    <h1>🎬 Vidéos</h1>
    <a href="f2rp" class="back-btn">← Retour</a>
</div>

<div class="video-container">
    <?php while ($video = $result_videos->fetch_assoc()): ?>
        <div class="video-item" data-video-id="<?= $video['id'] ?>">
            <video src="uploads/<?= htmlspecialchars($video['fichier']) ?>" loop muted></video>
            <div class="video-overlay">
                <h3><?= htmlspecialchars($video['titre']) ?></h3>
                <button class="like-btn" onclick="toggleLike(<?= $video['id'] ?>)">
                    <span class="heart">♥</span>
                    <span class="like-count">0</span>
                </button>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<script>
// Lecture automatique de la vidéo visible
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        const video = entry.target.querySelector('video');
        if (entry.isIntersecting) {
            video.play();
        } else {
            video.pause();
        }
    });
}, { threshold: 0.5 });

document.querySelectorAll('.video-item').forEach(item => {
    observer.observe(item);
});

// Système de likes
function toggleLike(videoId) {
    const btn = document.querySelector(`[data-video-id="${videoId}"] .like-btn`);
    const countSpan = btn.querySelector('.like-count');
    let count = parseInt(countSpan.textContent);
    
    if (btn.classList.contains('liked')) {
        btn.classList.remove('liked');
        count--;
    } else {
        btn.classList.add('liked');
        count++;
    }
    
    countSpan.textContent = count;
    
    // Sauvegarde locale
    localStorage.setItem(`video_${videoId}_likes`, count);
    localStorage.setItem(`video_${videoId}_liked`, btn.classList.contains('liked'));
}

// Charger les likes au démarrage
window.addEventListener('load', () => {
    document.querySelectorAll('.video-item').forEach(item => {
        const videoId = item.dataset.videoId;
        const savedLikes = localStorage.getItem(`video_${videoId}_likes`) || 0;
        const wasLiked = localStorage.getItem(`video_${videoId}_liked`) === 'true';
        
        item.querySelector('.like-count').textContent = savedLikes;
        if (wasLiked) {
            item.querySelector('.like-btn').classList.add('liked');
        }
    });
});
</script>

<?php if ($mode_noel_active): ?>
    <script src="assets/js/noel.js"></script>
<?php endif; ?>
    <script src="assets/js/secret-access.js"></script>
</body>
</html>