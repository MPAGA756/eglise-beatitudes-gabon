<?php
require_once 'includes/config.php';
require_once 'includes/check_evenements.php';

// Récupérer les annonces, les plus récentes en haut
$sql = "SELECT * FROM annonces ORDER BY date_annonce DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">


    <title>Annonces - Église</title>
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
            text-align: center;
            color: #5c4033;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #f3e5d3;
            color: #5c4033;
        }

        tr:nth-child(even) {
            background-color: #fef9f3;
        }

        @media (max-width: 700px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }

            thead tr {
                display: none;
            }

            td {
                padding-left: 50%;
                position: relative;
                text-align: right;
            }

            td::before {
                content: attr(data-label);
                position: absolute;
                left: 10px;
                font-weight: bold;
                color: #5c4033;
                text-align: left;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Dernières Annonces</h1>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Contenu</th>
                    <th>Date Annonce</th>
                    <th>Date Création</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($annonce = $result->fetch_assoc()): ?>
                    <tr>
                        <td data-label="Titre"><?= htmlspecialchars($annonce['titre']) ?></td>
                        <td data-label="Contenu"><?= nl2br(htmlspecialchars($annonce['contenu'])) ?></td>
                        <td data-label="Date Annonce"><?= htmlspecialchars($annonce['date_annonce']) ?></td>
                        <td data-label="Date Création"><?= htmlspecialchars($annonce['date_creation']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Aucune annonce pour le moment.</p>
    <?php endif; ?>
</div>
<?php if ($mode_noel_active): ?>
       <script src="assets/js/noel.js"></script>
   <?php endif; ?>
    <script src="assets/js/secret-access.js"></script>
</body>
</html>
