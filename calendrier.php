<?php
require_once 'includes/config.php';
require_once 'includes/check_evenements.php';

// Récupération du fichier PDF
$result = $conn->query("SELECT fichier_pdf FROM programme_liturgique ORDER BY id DESC LIMIT 1");
$row = $result->fetch_assoc();
$fichier_pdf = $row ? $row['fichier_pdf'] : null;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Calendrier Liturgique</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Georgia', serif;
            background: url('assets/images/1.jpg') center/cover no-repeat fixed;
            animation: slideBackground 250s infinite;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            text-align: center;
            color: white;
        }
         @keyframes slideBackground {
    0% { background-image: url('assets/images/a.jpg'); }
    5% { background-image: url('assets/images/b.jpg'); }
    10% { background-image: url('assets/images/fond-eglise.jpg'); }
    15% { background-image: url('assets/images/fond-eglise2.jpg'); }
    20% { background-image: url('assets/images/k.jpg'); }
    25% { background-image: url('assets/images/n.jpg'); }
    30% { background-image: url('assets/images/o.jpg'); }
    35% { background-image: url('assets/images/g.jpg'); }
    40% { background-image: url('assets/images/d.jpg'); }
    45% { background-image: url('assets/images/e.jpg'); }
    50% { background-image: url('assets/images/p.jpg'); }
    55% { background-image: url('assets/images/q.jpg'); }
    60% { background-image: url('assets/images/r.jpg'); }
    65% { background-image: url('assets/images/i.jpg'); }
    70% { background-image: url('assets/images/f.jpg'); }
    75% { background-image: url('assets/images/m.jpg'); }
    80% { background-image: url('assets/images/h.jpg'); }
    85% { background-image: url('assets/images/l.jpg'); }
    90% { background-image: url('assets/images/c.jpg'); }
    95% { background-image: url('assets/images/j.jpg'); }
    100% { background-image: url('assets/images/a.jpg'); }
}
        .fixed-header {
            background-color: rgba(92, 64, 51, 0.0);
            color: white;
            text-align: center;
            padding: 10px;
            position: fixed;
            width: 100%;
            top: 0;
            left: 0;
            z-index: 999;
            font-size: 28px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.3);
        }
        .fade-in-text {

            opacity: 0;
            transform: translateY(-20px);
            animation: fadeInUp 2s forwards;
        }
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .content {
            margin-top: 400px;
            background-color: rgba(0, 0, 0, 0.5);
            padding: 10px;
            border-radius: 30px;
            max-width: 500px;
            width: 30%;
        }
        .content p {
            font-size: 20px;
            margin-bottom: 20px;
        }
        .content a {
            font-size: 22px;
            color: #00ccff;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s ease;
            display: inline-block;
            padding: 15px 30px;
            background-color: rgba(0, 204, 255, 0.2);
            border-radius: 10px;
            border: 2px solid #00ccff;
        }
        .content a:hover {
            color: #ffffff;
            background-color: rgba(0, 204, 255, 0.4);
            text-decoration: none;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <header class="fixed-header">
        <h3 class="fade-in-text" style="color:black;" >Calendrier Liturgique</h3>
    </header>
    <div class="content">
        <?php if ($fichier_pdf): ?>
            <a href="uploads/<?= htmlspecialchars($fichier_pdf) ?>" target="_blank">
                📄 Voir le calendrier liturgique (PDF)
            </a>
        <?php else: ?>
            <p>Aucun calendrier n'a été défini pour l'instant.</p>
        <?php endif; ?>
    </div>
    <?php if ($mode_noel_active): ?>
       <script src="assets/js/noel.js"></script>
    <?php endif; ?>
    <script src="assets/js/secret-access.js"></script>
</body>
</html>