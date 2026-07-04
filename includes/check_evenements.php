<?php
// Fichier à inclure dans toutes les pages visiteurs pour vérifier les modes événements

// Vérifier si le Mode Noël est activé
$mode_noel_active = false;
$mode_paques_active = false;

// Vérifier que la connexion existe
if (isset($conn)) {
    $result = $conn->query("SELECT cle, valeur FROM parametres_site WHERE cle IN ('mode_noel', 'mode_paques')");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            if ($row['cle'] == 'mode_noel' && $row['valeur'] == '1') {
                $mode_noel_active = true;
            }
            if ($row['cle'] == 'mode_paques' && $row['valeur'] == '1') {
                $mode_paques_active = true;
            }
        }
    }
}
?>