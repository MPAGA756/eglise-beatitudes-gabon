<?php
require_once 'includes/config.php';
require_once 'includes/check_evenements.php';

// Récupération des programmes annuels  
$sql_annuel = "SELECT affiche FROM programme WHERE type = 'annuel' ORDER BY date_ajout DESC";
$stmt_annuel = $conn->prepare($sql_annuel);
$stmt_annuel->execute();
$result_annuel = $stmt_annuel->get_result();

// Récupération des programmes mensuels (12 mois ordonnés)
$sql_mensuel = "SELECT affiche, mois FROM programme WHERE type = 'mensuel' ORDER BY mois ASC";
$stmt_mensuel = $conn->prepare($sql_mensuel);
$stmt_mensuel->execute();
$result_mensuel = $stmt_mensuel->get_result();

$programmes_mensuels = [];
while ($row = $result_mensuel->fetch_assoc()) {
    $programmes_mensuels[] = $row;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Affiche des Programmes - Église</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #fffdf7;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            background-color: #fffaf0;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h1 {
            color: #5c4033;
            margin-bottom: 30px;
            text-align: center;
            font-size: 2.5em;
        }

        h2 {
            color: #5c4033;
            margin: 40px 0 20px 0;
            text-align: center;
            font-size: 1.8em;
            border-bottom: 2px solid #d4a574;
            padding-bottom: 10px;
        }

        .section {
            margin-bottom: 50px;
        }

        .section:last-child {
            margin-bottom: 0;
        }

        /* Programme Annuel - comme avant */
        .affiches-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            align-items: flex-start;
        }

        .affiche {
            flex: 1 1 calc(50% - 10px);
            max-width: calc(50% - 10px);
            min-height: 500px;
            display: flex;
            flex-direction: column;
        }

        .affiche-wrapper {
            position: relative;
            width: 100%;
            height: 500px;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            background-color: #f8f8f8;
        }

        .affiche img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
            transition: transform 0.3s ease;
        }

        .affiche-wrapper:hover img {
            transform: scale(1.02);
        }

        /* SLIDER MENSUEL */
        .slider-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 30px 0;
        }

        .programme-slider {
            width: 80%;
            height: 600px;
            overflow: hidden;
            position: relative;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            background-color: #f8f8f8;
        }

        .programme-slider img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            position: absolute;
            opacity: 0;
            transition: opacity 0.5s ease-in-out, transform 0.5s ease-in-out;
        }

        .programme-slider img.active {
            opacity: 1;
            transform: translateX(0);
        }

        .programme-slider img.slide-out-left {
            transform: translateX(-100%);
        }

        .programme-slider img.slide-in-right {
            transform: translateX(100%);
            opacity: 0;
        }

        /* Boutons flèches */
        .slider-btn {
            position: absolute;
            background: rgba(255,255,255,0.9);
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            font-size: 24px;
            cursor: pointer;
            z-index: 10;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: all 0.3s;
            color: #5c4033;
            font-weight: bold;
        }

        .slider-btn:hover {
            background: white;
            transform: scale(1.1);
        }

        .slider-btn.prev {
            left: 20px;
        }

        .slider-btn.next {
            right: 20px;
        }

        /* Indicateur du mois */
        .month-indicator {
            text-align: center;
            margin-top: 20px;
            font-size: 1.2em;
            color: #5c4033;
            font-weight: bold;
        }

        .no-programme {
            text-align: center;
            color: #666;
            font-style: italic;
            padding: 40px;
            background-color: #f9f9f9;
            border-radius: 8px;
            border: 2px dashed #ddd;
            margin: 20px 0;
        }

        @media (max-width: 768px) {
            .affiche {
                flex: 1 1 100%;
                max-width: 100%;
                min-height: 400px;
            }
            
            .affiche-wrapper {
                height: 400px;
            }

            .programme-slider {
                width: 90%;
                height: 450px;
            }

            .slider-btn {
                width: 40px;
                height: 40px;
                font-size: 18px;
            }

            .slider-btn.prev {
                left: 10px;
            }

            .slider-btn.next {
                right: 10px;
            }
        }

        @media (max-width: 500px) {
            .container {
                padding: 20px;
                margin: 20px auto;
            }
            
            .affiche {
                min-height: 350px;
            }
            
            .affiche-wrapper {
                height: 350px;
            }

            .programme-slider {
                height: 400px;
            }

            h1 {
                font-size: 2em;
            }

            h2 {
                font-size: 1.5em;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Programmes de l'Église</h1>

    <!-- Section Programme Mensuel (EN HAUT) -->
    <div class="section">
        <h2>Programme Mensuel</h2>
        <?php if (!empty($programmes_mensuels)): ?>
            <div class="slider-wrapper">
                <button class="slider-btn prev" onclick="changeMonth(-1)">❮</button>
                <div class="programme-slider">
                    <?php foreach ($programmes_mensuels as $index => $prog): ?>
                        <img src="uploads/<?= htmlspecialchars($prog['affiche']) ?>" 
                             alt="Programme <?= htmlspecialchars($prog['mois']) ?>" 
                             data-month="<?= $index + 1 ?>">
                    <?php endforeach; ?>
                </div>
                <button class="slider-btn next" onclick="changeMonth(1)">❯</button>
            </div>
            <div class="month-indicator" id="monthName"></div>
        <?php else: ?>
            <div class="no-programme">
                <p>Aucun programme mensuel disponible pour le moment.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Section Programme Annuel (EN BAS) -->
    <div class="section">
        <h2>Programme Annuel</h2>
        <?php if ($result_annuel->num_rows > 0): ?>
            <div class="affiches-container">
                <?php while ($row = $result_annuel->fetch_assoc()): ?>
                    <div class="affiche">
                        <div class="affiche-wrapper">
                            <img src="uploads/<?= htmlspecialchars($row['affiche']) ?>" alt="Affiche Programme Annuel">
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-programme">
                <p>Aucun programme annuel disponible pour le moment.</p>
            </div>
        <?php endif; ?>
    </div>

</div>

<script>
// Noms des mois en français
const monthNames = [
    'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin',
    'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'
];

let currentMonth = new Date().getMonth() + 1; // Mois actuel (1-12)
const monthImages = document.querySelectorAll('.programme-slider img');

// Afficher le mois actuel au démarrage
function initSlider() {
    if (monthImages.length === 0) return;
    
    // Par défaut, affiche le 1er mois si le mois actuel n'existe pas
    let foundMonth = false;
    monthImages.forEach(img => {
        if (parseInt(img.dataset.month) === currentMonth) {
            img.classList.add('active');
            foundMonth = true;
        }
    });
    
    if (!foundMonth && monthImages.length > 0) {
        currentMonth = 1;
        monthImages[0].classList.add('active');
    }
    
    updateMonthName();
}

// Mettre à jour le nom du mois affiché
function updateMonthName() {
    const indicator = document.getElementById('monthName');
    if (indicator) {
        indicator.textContent = monthNames[currentMonth - 1];
    }
}

// Changer de mois avec les flèches
function changeMonth(direction) {
    if (monthImages.length === 0) return;
    
    const activeImg = document.querySelector('.programme-slider img.active');
    if (!activeImg) return;
    
    activeImg.classList.remove('active');
    
    if (direction === -1) {
        activeImg.classList.add('slide-out-left');
    }
    
    currentMonth += direction;
    
    // Boucler (1-12)
    if (currentMonth > monthImages.length) currentMonth = 1;
    if (currentMonth < 1) currentMonth = monthImages.length;
    
    const nextImg = document.querySelector(`.programme-slider img[data-month="${currentMonth}"]`);
    
    if (nextImg) {
        setTimeout(() => {
            activeImg.classList.remove('slide-out-left');
            nextImg.classList.add('active');
            updateMonthName();
        }, 100);
    }
}

// Initialiser au chargement
if (monthImages.length > 0) {
    initSlider();
}
</script>

<?php if ($mode_noel_active): ?>
    <script src="assets/js/noel.js"></script>
<?php endif; ?>
    <script src="assets/js/secret-access.js"></script>
</body>
</html>