<?php
require_once 'includes/config.php';
require_once 'includes/check_evenements.php';

// Récupérer tous les groupes de prière
$groupes = $conn->query("SELECT * FROM groupes_priere ORDER BY id ASC");
$liste_groupes = [];
while ($row = $groupes->fetch_assoc()) {
    $liste_groupes[] = $row;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nos groupes de spiritualité</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #fffdf7;
            --card-bg: #fff5e6;
            --accent: #5c4033;
            --text: #333;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text);
            font-family: 'Space Grotesk', 'Segoe UI', sans-serif;
            overflow-x: hidden;
        }

        /* Hero Section */
        .hero {
            height: 80vh;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            position: relative;
            z-index: 1;
            padding: 0 20px;
            background: linear-gradient(135deg, #fff5e6 0%, #fffaf0 100%);
        }

        .reveal-text {
            font-size: 4vw;
            line-height: 1.2;
            text-align: center;
            color: var(--accent);
            clip-path: polygon(0 100%, 100% 100%, 100% 100%, 0% 100%);
            opacity: 0;
            transform: translateY(50px);
            animation: textReveal 1.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .reveal-text span {
            color: #d4a574;
        }

        .hero-description {
            max-width: 700px;
            text-align: center;
            margin-top: 20px;
            font-size: 1.1rem;
            color: #666;
            line-height: 1.6;
            opacity: 0;
            animation: fadeIn 1.5s ease-in-out 0.5s forwards;
        }

        .scroll-indicator {
            position: absolute;
            bottom: 40px;
            font-size: 0.9rem;
            opacity: 0.6;
            animation: bounce 2s infinite;
            color: var(--accent);
        }

        /* Stacking Cards Container */
        .stack-area {
            padding-bottom: 20vh;
            max-width: 1000px;
            margin: 0 auto;
            position: relative;
            padding-left: 20px;
            padding-right: 20px;
        }

        /* Card Styling */
        .card {
            height: 450px;
            position: sticky;
            top: 15vh;
            background: var(--card-bg);
            border: 2px solid rgba(92, 64, 51, 0.1);
            border-radius: 24px;
            padding: 40px;
            margin-bottom: 10vh;
            display: flex;
            align-items: center;
            justify-content: space-between;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(92, 64, 51, 0.15);
            transform-origin: center top;
            transition: transform 0.3s ease-out, filter 0.3s ease-out;
            will-change: transform;
        }

        .card:nth-child(odd) {
            background: linear-gradient(145deg, #fff8f0, #fffaf5);
        }

        .card:nth-child(even) {
            background: linear-gradient(145deg, #fff5e6, #fff8f0);
        }

        .card-content {
            flex: 1;
            padding-right: 40px;
            z-index: 2;
        }

        .card h2 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: var(--accent);
            font-weight: 700;
        }

        .card-num {
            font-size: 0.9rem;
            color: #d4a574;
            margin-bottom: 20px;
            display: block;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .card p {
            font-size: 1rem;
            color: #666;
            max-width: 400px;
            line-height: 1.6;
        }

        .card-link {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 25px;
            background: var(--accent);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: background 0.3s ease;
        }

        .card-link:hover {
            background: #7a5a48;
            transform: translateY(-2px);
        }

        .card-img {
            flex: 1;
            height: 100%;
            background: #f0e5d8;
            border-radius: 12px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.9;
            transition: transform 0.6s ease;
        }

        .card:hover .card-img img {
            transform: scale(1.1);
            opacity: 1;
        }

        /* Placeholder pour groupes sans image */
        .card-img-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: rgba(92, 64, 51, 0.2);
        }

        /* Animations */
        @keyframes textReveal {
            to {
                clip-path: polygon(0 0, 100% 0, 100% 100%, 0% 100%);
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
            }
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-10px);
            }
            60% {
                transform: translateY(-5px);
            }
        }

        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .hero {
                height: 60vh;
                padding: 0 15px;
            }

            .reveal-text {
                font-size: 2.5rem;
            }

            .hero-description {
                font-size: 1rem;
            }

            .card {
                flex-direction: column;
                height: auto;
                min-height: 60vh;
                padding: 24px;
                top: 10vh;
                margin-bottom: 5vh;
            }

            .card-content {
                padding-right: 0;
                margin-bottom: 24px;
                flex: 0;
            }

            .card h2 {
                font-size: 2rem;
            }

            .card p {
                font-size: 0.95rem;
            }

            .card-img {
                height: 250px;
                width: 100%;
                flex: 0 0 auto;
            }
        }
    </style>
</head>
<body>

    <!-- Section Hero -->
    <section class="hero">
        <h1 class="reveal-text">
            Nos groupes de<br>
            <span>Spiritualité</span>
        </h1>
        <p class="hero-description">
            Nous avons huit groupes en tout : les Amis de l'Agneau, les disciples de l'Agneau,
            la CMRP, le groupe Pentecôte, les EDM, la Chorale Gloria Dei, la chorale des enfants,
            le groupe des enfants de chœur, Flamme d'amour.
        </p>
        <div class="scroll-indicator">DÉCOUVRIR NOS GROUPES ↓</div>
    </section>

    <!-- Stack Area avec les cartes des groupes -->
    <div class="stack-area">
        <?php if (empty($liste_groupes)): ?>
            <div style="text-align: center; padding: 100px 20px; color: #666;">
                <p>Aucun groupe de prière disponible pour le moment.</p>
            </div>
        <?php else: ?>
            <?php foreach ($liste_groupes as $index => $groupe): ?>
                <div class="card">
                    <div class="card-content">
                        <span class="card-num"><?= str_pad($index + 1, 2, '0', STR_PAD_LEFT) ?>. GROUPE</span>
                        <h2><?= htmlspecialchars($groupe['nom']) ?></h2>
                        <p><?= htmlspecialchars($groupe['description'] ?? 'Découvrez ce groupe de prière et rejoignez-nous dans notre cheminement spirituel.') ?></p>
                        <a href="k4ly?id=<?= $groupe['id'] ?>" class="card-link">En savoir plus →</a>
                    </div>
                    <div class="card-img">
                        <?php if (!empty($groupe['photo'])): ?>
                            <img src="uploads/<?= htmlspecialchars($groupe['photo']) ?>" alt="<?= htmlspecialchars($groupe['nom']) ?>">
                        <?php else: ?>
                            <div class="card-img-placeholder">✝</div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Section finale -->
    <section class="hero" style="height: 40vh; background: transparent;">
        <p style="color: #999;">Rejoignez-nous dans la prière 🙏</p>
    </section>

    <script>
        const cards = document.querySelectorAll('.card');
        window.addEventListener('scroll', () => {
            const viewportHeight = window.innerHeight;
            const isMobile = window.innerWidth <= 768;
            const stickyTopOffset = isMobile ? viewportHeight * 0.10 : viewportHeight * 0.15;

            cards.forEach((card, index) => {
                const nextCard = cards[index + 1];
                if (nextCard) {
                    const nextRect = nextCard.getBoundingClientRect();
                    const distance = nextRect.top - stickyTopOffset;

                    if (distance < viewportHeight && distance > 0) {
                        const maxShrink = isMobile ? 0.95 : 0.90;
                        const factor = (1 - maxShrink) / viewportHeight;
                        const scale = 1 - ((viewportHeight - distance) * factor);
                        const finalScale = Math.max(maxShrink, Math.min(1, scale));
                        const brightness = Math.max(0.6, Math.min(1, scale));

                        card.style.transform = `scale(${finalScale})`;
                        card.style.filter = `brightness(${brightness})`;
                    } else if (distance <= 0) {
                        const maxShrink = isMobile ? 0.95 : 0.90;
                        card.style.transform = `scale(${maxShrink})`;
                        card.style.filter = `brightness(0.6)`;
                    } else {
                        card.style.transform = `scale(1)`;
                        card.style.filter = `brightness(1)`;
                    }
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