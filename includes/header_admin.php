<?php
session_start(); // 🔐 Obligatoire pour activer les sessions
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
?>

<header style="background-color: #5c4033; padding: 10px 20px; color: white; display: flex; align-items: center; justify-content: space-between;">
    <div style="display: flex; align-items: center;">
        <img src="../assets/images/logo.jpg" alt="Logo" style="height: 40px; margin-right: 15px;">
        <h1 style="font-size: 20px; margin: 0;">Admin Église Beatitudes</h1>
    </div>

    <div>
        <a href="logout.php" style="color: white; background: #3e2b1f; padding: 8px 12px; border-radius: 6px; text-decoration: none;">Déconnexion</a>
    </div>
</header>