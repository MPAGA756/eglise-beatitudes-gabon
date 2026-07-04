<?php

session_start();

require_once '../includes/config.php';



$erreur = '';



// Verrouillage anti-bruteforce léger basé sur la session

if (!isset($_SESSION['login_attempts'])) {

    $_SESSION['login_attempts'] = 0;

}



if ($_SERVER['REQUEST_METHOD'] === 'POST') {



    // ── 1) Honeypot : champ invisible pour un humain, visible pour un robot ──

    // Un visiteur humain ne voit jamais ce champ et ne peut donc pas le remplir.

    // Un bot qui remplit automatiquement tous les champs du formulaire le remplira.

    // S'il contient quoi que ce soit, on refuse direct, sans même toucher la BDD.

    // Nom volontairement neutre ("cnf_9x2") pour ne pas déclencher

    // l'auto-complétion du navigateur (ex: "site_web" était reconnu par

    // Chrome/Edge comme un champ "site internet" et se faisait remplir

    // automatiquement, provoquant de faux rejets pour de vrais humains).

    if (!empty($_POST['cnf_9x2'])) {

        usleep(500000); // petite latence pour décourager les scripts automatisés

        $erreur = "Identifiants incorrects.";

    }

    // ── 2) Limite de tentatives ──────────────────────────────────────────────

    elseif ($_SESSION['login_attempts'] >= 6) {

        $erreur = "Trop de tentatives. Réessaie dans quelques minutes.";

    }

    else {

        // ── 3) Authentification ──────────────────────────────────────────────

        $username = $_POST['username'] ?? '';

        $password = $_POST['password'] ?? '';



        $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");

        $stmt->bind_param("s", $username);

        $stmt->execute();

        $result = $stmt->get_result();



        if ($result && $result->num_rows === 1) {

            $admin = $result->fetch_assoc();



            if (password_verify($password, $admin['password'])) {

                $_SESSION['admin'] = $admin['username'];

                unset($_SESSION['login_attempts']);

                header('Location: dashboard.php');

                exit;

            } else {

                $erreur = "Mot de passe incorrect.";

            }

        } else {

            $erreur = "Identifiant non trouvé.";

        }



        $_SESSION['login_attempts']++;

    }

}

?>



<!DOCTYPE html>

<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="robots" content="noindex, nofollow">



    <title>Connexion Admin</title>

    <style>

        * {

            margin: 0;

            padding: 0;

            box-sizing: border-box;

        }



        body {

            height: 100vh;

            background: linear-gradient(to bottom, #5c4033, #fff5e1);

            font-family: 'Segoe UI', sans-serif;

            display: flex;

            justify-content: center;

            align-items: center;

        }



        .login-box {

            background-color: white;

            padding: 40px;

            border-radius: 12px;

            box-shadow: 0 8px 25px rgba(0,0,0,0.2);

            width: 350px;

        }



        .login-box h2 {

            text-align: center;

            margin-bottom: 20px;

            color: #5c4033;

        }



        .login-box input {

            width: 100%;

            padding: 12px;

            margin-bottom: 18px;

            border: 1px solid #ccc;

            border-radius: 8px;

        }



        .login-box button {

            width: 100%;

            padding: 12px;

            background-color: #5c4033;

            border: none;

            color: white;

            font-weight: bold;

            border-radius: 8px;

            cursor: pointer;

            transition: background-color 0.3s ease;

        }



        .login-box button:hover {

            background-color: #3e2b1f;

        }



        .error {

            background-color: #ffe3e3;

            color: #a00;

            padding: 10px;

            border-radius: 6px;

            margin-bottom: 15px;

            text-align: center;

        }



        /* ── Honeypot ─────────────────────────────────────────────

           Invisible pour un humain (hors champ d'écran + masqué pour

           les lecteurs d'écran), mais présent dans le DOM, donc rempli

           par la plupart des bots qui remplissent tous les champs. */

        .hp-field {

            position: absolute;

            left: -9999px;

            top: -9999px;

            width: 1px;

            height: 1px;

            overflow: hidden;

        }

    </style>

</head>

<body>



<div class="login-box">

    <img src="../assets/images/logo.jpg" alt="Logo Église" style="max-width: 100px; display: block; margin: 0 auto 20px;">

    <h2>Connexion Admin</h2>



    <?php if (!empty($erreur)): ?>

        <div class="error"><?= htmlspecialchars($erreur) ?></div>

    <?php endif; ?>



    <form method="POST" autocomplete="off">

        <!-- Honeypot : nom neutre, ne JAMAIS ressembler à un champ standard -->

        <div class="hp-field" aria-hidden="true">

            <label for="cnf_9x2">Ne pas remplir</label>

            <input type="text" id="cnf_9x2" name="cnf_9x2" tabindex="-1" autocomplete="off">

        </div>



        <input type="text" name="username" placeholder="Nom Admin" required>

        <input type="password" name="password" placeholder="Mot de passe" required>



        <button type="submit">Se connecter</button>

    </form>

</div>



</body>

</html>