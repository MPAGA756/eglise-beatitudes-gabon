<style>
    .navbar {
        background-color: #333;
        padding: 15px;
        position: relative;
    }

    .navbar ul {
        list-style: none;
        display: flex;
        justify-content: center;
        gap: 30px;
        margin: 0;
        padding: 0;
    }

    .navbar a {
        color: white;
        text-decoration: none;
        font-weight: bold;
    }

    .navbar a:hover {
        text-decoration: underline;
    }

    /* BOUTON BURGER */
    .burger {
        display: none;
        flex-direction: column;
        cursor: pointer;
        position: absolute;
        top: 15px;
        right: 20px;
    }

    .burger span {
        height: 3px;
        width: 25px;
        background-color: white;
        margin: 4px;
        border-radius: 3px;
    }

    /* MENU CACHÉ PAR DÉFAUT */
    .navbar ul {
        transition: max-height 0.3s ease;
    }

    @media (max-width: 768px) {
        .navbar ul {
            flex-direction: column;
            max-height: 0;
            overflow: hidden;
            background-color: #333;
        }

        .navbar ul.show {
            max-height: 500px;
            padding: 10px 0;
        }

        .burger {
            display: flex;
        }
    }
</style>

<div class="navbar">
    <div class="burger" onclick="toggleMenu()">
        <span></span>
        <span></span>
        <span></span>
    </div>

    <ul id="navLinks">
        <li><a href="index.php">Accueil</a></li>
        <li><a href="presentation.php">Présentation</a></li>
        <li><a href="programme.php">Programme</a></li>
        <li><a href="activites.php">Activités</a></li>
        <li><a href="galerie.php">Galerie</a></li>
        <li><a href="https://www.facebook.com/share/1CCb8x5F7t/?mibextid=wwXIfr" target="_blank">Facebook</a></li>
    </ul>
</div>

<script>
    function toggleMenu() {
        const nav = document.getElementById('navLinks');
        nav.classList.toggle('show');
    }
</script>
