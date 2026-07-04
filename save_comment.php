<?php
require_once 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $message = $_POST['message'];

    $stmt = $conn->prepare("INSERT INTO commentaires (nom, message) VALUES (?, ?)");
    $stmt->bind_param("ss", $nom, $message);
    $stmt->execute();
    $stmt->close();

    header("Location: accueil.php");
    exit;
}
?>
