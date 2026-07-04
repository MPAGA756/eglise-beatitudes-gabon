<?php
// ============================================================
//  PAGE ACCUEIL — Communauté des Béatitudes du Gabon
//  Redesign "Lumière Divine" — accueil.php señor ✦
// ============================================================
require_once 'includes/config.php';
require_once 'includes/check_evenements.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Accueil — Communauté des Béatitudes du Gabon. Présentation, calendrier liturgique, annonces et plus.">
    <title>Accueil — Communauté des Béatitudes du Gabon</title>

    <style>
        /* ─── RESET & BASE ─────────────────────────────────── */
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --gold:        #C9A84C;
            --gold-light:  #E2C47A;
            --gold-dim:    rgba(201, 168, 76, 0.45);
            --gold-ghost:  rgba(201, 168, 76, 0.10);
            --gold-hover:  rgba(201, 168, 76, 0.20);
            --cream:       #F5EFE0;
            --cream-dim:   rgba(245, 239, 224, 0.55);
            --cream-faint: rgba(245, 239, 224, 0.20);
            --dark:        #080402;
            --dark-mid:    #100806;
            --dark-card:   rgba(12, 7, 4, 0.72);
            --font:        Palatino, 'Palatino Linotype', 'Book Antiqua', Georgia, serif;
        }

        html, body {
            min-height: 100vh;
            background: var(--dark);
            color: var(--cream);
            font-family: var(--font);
            overflow-x: hidden;
        }

        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: var(--dark); }
        ::-webkit-scrollbar-thumb { background: var(--gold-dim); border-radius: 2px; }

        /* ─── BACKGROUND SLIDESHOW ──────────────────────────── */
        /* Two stacked canvases for crossfade — JS handles swap */
        .bg-wrap {
            position: fixed;
            inset: 0;
            z-index: 0;
        }

        .bg-slide {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transition: opacity 2.2s ease;
            filter: sepia(45%) saturate(55%) brightness(0.38);
            transform: scale(1.04);
            transition: opacity 2.2s ease, transform 18s ease;
        }

        .bg-slide.active {
            opacity: 1;
            transform: scale(1.0);
        }

        /* Cinematic vignette & color overlays */
        .bg-ov {
            position: fixed;
            inset: 0;
            z-index: 1;
            background:
                radial-gradient(ellipse at center, transparent 50%, rgba(8,4,2,0.78) 100%),
                linear-gradient(to bottom, rgba(8,4,2,0.88) 0%, rgba(8,4,2,0.25) 18%, rgba(8,4,2,0.25) 80%, rgba(8,4,2,0.95) 100%);
            pointer-events: none;
        }

        /* ─── HEADER ────────────────────────────────────────── */
        header {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 48px;
            border-bottom: 1px solid rgba(201, 168, 76, 0.15);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            background: rgb(171 115 82 / 72%);--dark-card;
            transition: padding 0.4s ease, background 0.4s ease;
        }

        header.scrolled {
            padding: 14px 48px;
            background: rgba(8, 4, 2, 0.94);
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .nav-gem { color: var(--gold); font-size: 14px; opacity:1 }

        .nav-name {
            color: var(--gold);
            font-size: 10px;
            letter-spacing: 4px;
            text-transform: uppercase;
            opacity: 1;
             text-shadow:
        0 0 3px rgba(255,255,255,0.4),
        0 0 8px rgba(201,168,76,0.8),
        0 0 18px rgba(201,168,76,0.6);

        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .nav-back {
            color: var(--cream-dim);
            font-size: 9px;
            letter-spacing: 3px;
            text-transform: uppercase;
            text-decoration: none;
            transition: color 0.3s;
        }

        .nav-back:hover { color: var(--gold); }

        .nav-admin {
            color: var(--gold-dim);
            font-size: 9px;
            letter-spacing: 3px;
            text-transform: uppercase;
            border: 1px solid var(--gold-dim);
            padding: 8px 18px;
            text-decoration: none;
            transition: all 0.35s;
        }

        .nav-admin:hover {
            color: var(--gold);
            border-color: var(--gold);
            background: var(--gold-ghost);
        }

        /* ─── PAGE WRAPPER ──────────────────────────────────── */
        .page {
            position: relative;
            z-index: 10;
            padding-top: 120px;
        }

        /* ─── HERO STRIP ────────────────────────────────────── */
        .hero-strip {
            text-align: center;
            padding: 60px 24px 50px;
            opacity: 0;
            animation: fadeSlideUp 1s ease-out 0.3s forwards;
        }

        .hs-eyebrow {
            color: var(--gold);
            font-style: italic;
            font-size: 13px;
            letter-spacing: 6px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .hs-title {
            color: var(--cream);
            font-size: clamp(26px, 4vw, 44px);
            font-weight: 400;
            letter-spacing: 8px;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        .hs-title span {
    color: var(--gold-light);
    text-shadow: 0 0 8px rgba(226, 196, 122, 0.5);
}

        .hs-sep {
            width: 60px;
            height: 1px;
            background: linear-gradient(to right, transparent, var(--gold), transparent);
            margin: 0 auto;
        }

        /* ─── SECTION LABEL ──────────────────────────────────── */
        .section-label {
            text-align: center;
            color: var(--gold);
            font-size: 10px;
            letter-spacing: 5px;
            text-transform: uppercase;
            margin-bottom: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
        }

        .section-label::before,
        .section-label::after {
            content: '';
            display: block;
            width: 40px;
            height: 1px;
            background: var(--gold-dim);
        }

        /* ─── CARDS GRID ────────────────────────────────────── */
        .cards-section {
            padding: 0 40px 60px;
            opacity: 0;
            animation: fadeSlideUp 1s ease-out 0.6s forwards;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            max-width: 1100px;
            margin: 0 auto;
        }

        /* ─── SINGLE CARD ───────────────────────────────────── */
        .card {
            position: relative;
            overflow: hidden;
            background: rgb(171 115 82 / 72%);--dark-card;
            border: 1px solid rgba(201, 168, 76, 0.18);
            padding: 38px 28px 32px;
            text-align: center;
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 14px;
            cursor: pointer;
            transition: border-color 0.4s ease, transform 0.4s ease, background 0.4s ease;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);

            /* Staggered entrance */
            opacity: 0;
            animation: fadeSlideUp 0.8s ease-out forwards;
        }

        /* Stagger delays */
        .card:nth-child(1) { animation-delay: 0.7s; }
        .card:nth-child(2) { animation-delay: 0.85s; }
        .card:nth-child(3) { animation-delay: 1.0s; }
        .card:nth-child(4) { animation-delay: 1.15s; }
        .card:nth-child(5) { animation-delay: 1.3s; }
        .card:nth-child(6) { animation-delay: 1.45s; }

        /* Hover state */
        .card:hover {
            border-color: rgba(201, 168, 76, 0.6);
            transform: translateY(-6px);
            background: rgba(20, 12, 6, 0.85);
        }

        /* Gloss sweep */
        .card::after {
            content: '';
            position: absolute;
            top: -60%;
            left: -150%;
            width: 60%;
            height: 200%;
            background: linear-gradient(
                105deg,
                transparent 40%,
                rgba(201, 168, 76, 0.12) 50%,
                transparent 60%
            );
            transform: skewX(-20deg);
            transition: none;
        }

        .card:hover::after {
            animation: glossSweep 0.7s ease-out forwards;
        }

        @keyframes glossSweep {
            from { left: -150%; }
            to   { left:  200%; }
        }

        /* Top border accent — animated on hover */
        .card::before {
            content: '';
            position: absolute;
            top: 0; left: 50%;
            width: 0;
            height: 2px;
            background: linear-gradient(to right, transparent, var(--gold), transparent);
            transform: translateX(-50%);
            transition: width 0.5s ease;
        }

        .card:hover::before { width: 80%; }

        /* Card icon */
        .card-icon {
            font-size: 26px;
            color: var(--gold);
            line-height: 1;
            transition: transform 0.4s ease;
        }

        .card:hover .card-icon { transform: scale(1.15) rotate(-4deg); }

        /* Card title */
        .card-title {
            color: var(--cream);
            font-size: 15px;
            letter-spacing: 2px;
            font-weight: 400;
            text-transform: uppercase;
            transition: color 0.3s;
            line-height: 1.4;
        }

        .card:hover .card-title { color: var(--gold-light); }

        /* Card subtitle */
        .card-sub {
            color: var(--cream-dim);
            font-style: italic;
            font-size: 14px;
            letter-spacing: 1px;
        }

        /* Corner ornaments */
        .card-corner {
            position: absolute;
            width: 8px;
            height: 8px;
            border-color: var(--gold-dim);
            border-style: solid;
            transition: border-color 0.4s, width 0.4s, height 0.4s;
        }

        .card-corner.tl { top: 8px; left: 8px;  border-width: 1px 0 0 1px; }
        .card-corner.br { bottom: 8px; right: 8px; border-width: 0 1px 1px 0; }

        .card:hover .card-corner { border-color: var(--gold); width: 12px; height: 12px; }

        /* Special "annonces" card — highlighted */
        .card.featured {
            border-color: rgba(201, 168, 76, 0.38);
            background: rgb(47 90 90);
        }

        .card.featured .card-badge {
            display: inline-block;
            background: rgba(201, 168, 76, 0.15);
            border: 1px solid var(--gold-dim);
            color: var(--gold);
            font-size: 8px;
            letter-spacing: 3px;
            text-transform: uppercase;
            padding: 3px 10px;
            margin-bottom: 2px;
        }
         
        .card-annonce{
         font-size: 20px;
         color:black ;


        }
        /* ─── SEPARATOR ─────────────────────────────────────── */
        .page-sep {
            max-width: 600px;
            margin: 10px auto 60px;
            height: 1px;
            background: linear-gradient(to right, transparent, rgba(201,168,76,0.2), transparent);
        }

        /* ─── COMMENT SECTION ───────────────────────────────── */
        .comment-section {
            max-width: 680px;
            margin: 0 auto 80px;
            padding: 0 24px;
            opacity: 0;
            animation: fadeSlideUp 1s ease-out 1.6s forwards;
        }

        .comment-section .section-label { margin-bottom: 32px; }

        .comment-card {
            background: rgba(12, 7, 4, 0.35);--dark-card;
            border: 1px solid rgba(201, 168, 76, 0.18);
            padding: 44px 44px 40px;
            backdrop-filter: blur(8px);
        }

        .comment-card h2 {
            color: var(--cream);
            font-size: 18px;
            font-weight: 400;
            letter-spacing: 3px;
            text-transform: uppercase;
            text-align: center;
            margin-bottom: 8px;
        }

        .comment-verse {
            text-align: center;
            font-style: italic;
            color: var(--gold);
            font-size: 13px;
            letter-spacing: 2px;
            margin-bottom: 32px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            color: var(--gold);
            font-size: 11px;
            letter-spacing: 4px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .form-input,
        .form-textarea {
            width: 100%;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(201,168,76,0.2);
            color: var(--cream);
            font-family: var(--font);
            font-size: 14px;
            padding: 14px 18px;
            outline: none;
            transition: border-color 0.35s ease, background 0.35s ease;
            border-radius: 0;
            -webkit-appearance: none;
        }

        .form-input::placeholder,
        .form-textarea::placeholder {
            color: rgba(245,239,224,0.25);
            font-style: italic;
        }

        .form-input:focus,
        .form-textarea:focus {
            border-color: var(--gold-dim);
            background: rgba(255,255,255,0.07);
        }

        .form-textarea {
            resize: vertical;
            min-height: 130px;
        }

        .form-btn {
            display: block;
            width: 100%;
            position: relative;
            background: var(--gold-ghost);
            border: 1px solid var(--gold-dim);
            color: var(--gold);
            font-family: var(--font);
            font-size: 10px;
            letter-spacing: 6px;
            text-transform: uppercase;
            padding: 18px;
            cursor: pointer;
            transition: background 0.4s ease, border-color 0.4s ease, color 0.4s ease;
            margin-top: 10px;
        }

        .form-btn:hover {
            background: var(--gold-hover);
            border-color: var(--gold);
            color: var(--cream);
        }

        /* ─── FOOTER ────────────────────────────────────────── */
        footer {
            position: relative;
            z-index: 10;
            background: rgb(171 115 82 / 72%);--dark-card;
            border-top: 1px solid rgba(201,168,76,0.12);
            padding: 44px 48px 32px;
        }

        .footer-inner {
            max-width: 900px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 28px;
        }

        .footer-ornament {
    color: var(--gold-light);
    font-size: 16px;
    opacity: 1;
    text-shadow:
        0 0 3px rgba(255,255,255,0.4),
        0 0 8px rgba(201,168,76,0.8),
        0 0 18px rgba(201,168,76,0.6);
}

        /* ─── BARRE SOCIALE VERTICALE LATÉRALE ─────────────────── */
        .social-sidebar {
            position: fixed;
            top: 50%;
            right: 22px;
            transform: translateY(-50%);
            z-index: 50;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 18px;
            padding: 16px 10px;
            background: rgba(8, 4, 2, 0.55);
            border: 1px solid var(--gold-dim);
            border-radius: 30px;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            cursor: grab;
            touch-action: none;
            user-select: none;
        }

        .social-sidebar.dragging {
            cursor: grabbing;
            transition: none !important;
            opacity: 0.85;
        }

        .social-sidebar .drag-handle {
            width: 22px;
            height: 4px;
            border-radius: 3px;
            background: var(--gold-dim);
            margin-bottom: 2px;
        }

        .social-sidebar a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1px solid var(--gold-dim);
            overflow: hidden;
            transition: border-color 0.3s ease, transform 0.3s ease;
        }

        .social-sidebar a:hover {
            border-color: var(--gold);
            transform: translateX(-3px);
        }

        .social-sidebar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: grayscale(35%);
            transition: filter 0.3s ease;
        }

        .social-sidebar a:hover img {
            filter: grayscale(0%);
        }

        .social-sidebar::before,
        .social-sidebar::after {
            content: '';
            width: 1px;
            height: 14px;
            background: var(--gold-dim);
        }

        @media (max-width: 768px) {
            .social-sidebar {
                top: auto;
                bottom: 18px;
                right: 50%;
                transform: translateX(50%);
                flex-direction: row;
                border-radius: 30px;
            }

            .social-sidebar .drag-handle {
                width: 4px;
                height: 22px;
                margin-bottom: 0;
                margin-right: 2px;
            }

            .social-sidebar::before,
            .social-sidebar::after {
                width: 14px;
                height: 1px;
            }
        }

        .footer-sep {
            width: 60px;
            height: 1px;
            background: linear-gradient(to right, transparent, var(--gold-dim), transparent);
        }

        .footer-copy {
            color: rgba(201,168,76,0.98);
            font-size: 20px;
            letter-spacing: 3px;
            text-transform: uppercase;
            font-style: italic;
        }

        /* ─── SLIDE COUNTER ─────────────────────────────────── */
        .slide-counter {
            position: fixed;
            bottom: 28px;
            right: 28px;
            z-index: 20;
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .slide-dot {
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: rgba(201,168,76,0.25);
            transition: background 0.4s, transform 0.4s;
            cursor: pointer;
        }

        .slide-dot.active {
            background: var(--gold);
            transform: scale(1.5);
        }

        /* ─── ANIMATIONS ────────────────────────────────────── */
        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ─── RESPONSIVE ────────────────────────────────────── */
        @media (max-width: 768px) {
            header { padding: 18px 20px; }
            header.scrolled { padding: 12px 20px; }
            .nav-name { font-size: 8px; letter-spacing: 2px; }
            .nav-back { display: none; }
            .cards-section { padding: 0 16px 48px; }
            .cards-grid { grid-template-columns: 1fr 1fr; gap: 14px; }
            .card { padding: 28px 18px 24px; }
            .comment-card { padding: 28px 22px; }
            footer { padding: 36px 20px 28px; }
        }

        @media (max-width: 480px) {
            .cards-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- ═══ BARRE SOCIALE VERTICALE ═══════════════════════════ -->
    <nav class="social-sidebar" id="social-sidebar" aria-label="Réseaux sociaux">
        <div class="drag-handle" aria-hidden="true"></div>
        <a href="https://paulmariemba.org/" target="_blank" rel="noopener" title="Site personnel du Père">
            <img src="assets/images/chrome.jpg" alt="Site personnel du Père">
        </a>
        <a href="https://m.youtube.com/channel/UCUlnBfkZAW3v4jrzgD76IsA" target="_blank" rel="noopener" title="YouTube">
            <img src="assets/images/ytb.png" alt="YouTube">
        </a>
        <a href="https://www.facebook.com/Paulmariemba?_rdc=1&_rdr" target="_blank" rel="noopener" title="Facebook">
            <img src="assets/images/fbk.png" alt="Facebook">
        </a>
    </nav>

    <!-- ═══ BACKGROUND SLIDESHOW ══════════════════════════════ -->
    <div class="bg-wrap">
        <div class="bg-slide" id="slide-a"></div>
        <div class="bg-slide" id="slide-b"></div>
    </div>
    <div class="bg-ov"></div>

    <!-- Slide dots indicator -->
    <div class="slide-counter" id="slide-counter"></div>

    <!-- ═══ HEADER ════════════════════════════════════════════ -->
    <header id="main-header">
        <a href="./" class="nav-left">
            <span class="nav-gem">✦</span>
            <span class="nav-name">Béatitudes &nbsp;·&nbsp; Gabon</span>
        </a>
        <div class="nav-right">
            <a href="./" class="nav-back">← Retour</a>
        </div>
    </header>

    <!-- ═══ PAGE ══════════════════════════════════════════════ -->
    <main class="page">

        <!-- Hero strip -->
        <div class="hero-strip">
            <div class="hs-eyebrow">Bienvenue dans notre</div>
            <h1 class="hs-title">Espace <span>Communautaire</span></h1>
            <div class="hs-sep"></div>
        </div>

        <!-- Navigation cards -->
        <section class="cards-section">
            <div class="section-label">Nos rubriques</div>
            <div class="cards-grid">

                <a href="q3mx" class="card">
                    <div class="card-corner tl"></div>
                    <div class="card-corner br"></div>
                    <div class="card-icon">✝</div>
                    <div class="card-title">Présentation</div>
                    <div class="card-sub">Notre histoire & vocation</div>
                </a>

                <a href="j6ht" class="card">
                    <div class="card-corner tl"></div>
                    <div class="card-corner br"></div>
                    <div class="card-icon">☩</div>
                    <div class="card-title">Calendrier liturgique</div>
                    <div class="card-sub">Messes & temps forts</div>
                </a>

                <a href="n8vd" class="card">
                    <div class="card-corner tl"></div>
                    <div class="card-corner br"></div>
                    <div class="card-icon">✦</div>
                    <div class="card-title">Réalités d'alliance</div>
                    <div class="card-sub">Groupes de prière</div>
                </a>

                <a href="p1zc" class="card featured">
                    <div class="card-corner tl"></div>
                    <div class="card-corner br"></div>
                    <div class="card-badge">Nouveau</div>
                    <div class="card-icon">◆</div>
                    <div class="card-annonce">Annonces</div>
                    <div class="card-sub">Actualités de la communauté</div>
                </a>

                <a href="f2rp" class="card">
                    <div class="card-corner tl"></div>
                    <div class="card-corner br"></div>
                    <div class="card-icon">❋</div>
                    <div class="card-title">Galerie</div>
                    <div class="card-sub">Photos & vidéos</div>
                </a>

                <a href="z9wt" class="card">
                    <div class="card-corner tl"></div>
                    <div class="card-corner br"></div>
                    <div class="card-icon">☽</div>
                    <div class="card-title">Programme annuel</div>
                    <div class="card-sub">Activités & retraites</div>
                </a>

            </div>
        </section>

        <div class="page-sep"></div>

        <!-- Comment form -->
        <section class="comment-section" id="commentaires">
            <div class="section-label">Témoignages</div>
            <div class="comment-card">
                <h2>Laissez un message</h2>
                <p class="comment-verse">« Que votre lumière brille devant les hommes » — Mt 5,16</p>

                <form action="c9mr" method="post" id="comment-form">
                    <div class="form-group">
                        <label for="nom" class="form-label">Votre nom</label>
                        <input
                            type="text"
                            id="nom"
                            name="nom"
                            class="form-input"
                            placeholder="Comment vous appelez-vous ?"
                            required
                        >
                    </div>
                    <div class="form-group">
                        <label for="message" class="form-label">Votre message</label>
                        <textarea
                            id="message"
                            name="message"
                            class="form-textarea"
                            placeholder="Partagez votre témoignage ou votre prière…"
                            required
                        ></textarea>
                    </div>
                    <button type="submit" class="form-btn">Envoyer &nbsp; ✦</button>
                </form>
            </div>
        </section>

    </main>

    <!-- ═══ FOOTER ════════════════════════════════════════════ -->
    <footer>
        <div class="footer-inner">
            <div class="footer-ornament">✦</div>
            <div class="footer-sep"></div>
            <div class="footer-copy">© 2026 Communauté des Béatitudes du Gabon</div>
        </div>
    </footer>

    <!-- ═══ NOËL ═══════════════════════════════════════════════ -->
    <?php if ($mode_noel_active): ?>
        <script src="assets/js/noel.js"></script>
    <?php endif; ?>

    <!-- ═══ SCRIPTS ══════════════════════════════════════════ -->
    <script>
    // ── 1. Header shrink on scroll ────────────────────────────
    const header = document.getElementById('main-header');
    window.addEventListener('scroll', () => {
        header.classList.toggle('scrolled', window.scrollY > 40);
    }, { passive: true });

    // ── 2. Cinematic crossfade slideshow ──────────────────────
    (function () {
        const images = [
            'assets/images/fond-eglise.jpg',
            'assets/images/b.jpg',
            'assets/images/r18.jpg',
            'assets/images/v.jpg',
            'assets/images/k.jpg',
            'assets/images/n.jpg',
            'assets/images/o.jpg',
            'assets/images/g.jpg',
            'assets/images/d.jpg',
            'assets/images/e.jpg',
            'assets/images/p.jpg',
            'assets/images/q.jpg',
            'assets/images/r.jpg',
            'assets/images/e5.jpg',
            'assets/images/z32.jpg',
            'assets/images/m.jpg',
            'assets/images/h.jpg',
            'assets/images/l.jpg',
            'assets/images/c.jpg',
            'assets/images/j.jpg',
            'assets/images/a.jpg'
        ];

        const slideA   = document.getElementById('slide-a');
        const slideB   = document.getElementById('slide-b');
        const counter  = document.getElementById('slide-counter');
        let current    = 0;
        let useA       = true;
        const DURATION = 9000; // ms per slide

        // Build dot indicators
        images.forEach((_, i) => {
            const dot = document.createElement('div');
            dot.className = 'slide-dot' + (i === 0 ? ' active' : '');
            dot.addEventListener('click', () => goTo(i));
            counter.appendChild(dot);
        });

        function getDots() { return counter.querySelectorAll('.slide-dot'); }

        function setSlide(idx) {
            const incoming = useA ? slideA : slideB;
            const outgoing = useA ? slideB : slideA;

            incoming.style.backgroundImage = `url('${images[idx]}')`;
            incoming.style.transition = 'opacity 2.2s ease, transform 18s ease';
            incoming.classList.add('active');
            incoming.style.transform = 'scale(1.04)';
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    incoming.style.transform = 'scale(1.0)';
                });
            });

            outgoing.classList.remove('active');
            useA = !useA;

            // Update dots
            getDots().forEach((d, i) => d.classList.toggle('active', i === idx));
        }

        function goTo(idx) {
            current = (idx + images.length) % images.length;
            setSlide(current);
        }

        function next() { goTo(current + 1); }

        // Init
        setSlide(0);
        let timer = setInterval(next, DURATION);

        // Pause on hover
        document.querySelector('.bg-wrap').addEventListener('mouseenter', () => clearInterval(timer));
        document.querySelector('.bg-wrap').addEventListener('mouseleave', () => {
            timer = setInterval(next, DURATION);
        });
    })();

    // ── 3. Cards tilt on mousemove ────────────────────────────
    document.querySelectorAll('.card').forEach(card => {
        card.addEventListener('mousemove', function (e) {
            const rect   = this.getBoundingClientRect();
            const cx     = rect.left + rect.width  / 2;
            const cy     = rect.top  + rect.height / 2;
            const dx     = (e.clientX - cx) / (rect.width  / 2);
            const dy     = (e.clientY - cy) / (rect.height / 2);
            const tiltX  = dy * -4;
            const tiltY  = dx *  4;
            this.style.transform = `translateY(-6px) rotateX(${tiltX}deg) rotateY(${tiltY}deg)`;
            this.style.transformOrigin = 'center center';
        });

        card.addEventListener('mouseleave', function () {
            this.style.transform = '';
        });
    });

    // ── 4. Form submit feedback ───────────────────────────────
    document.getElementById('comment-form').addEventListener('submit', function () {
        const btn = this.querySelector('.form-btn');
        btn.textContent = 'Envoi en cours…';
        btn.style.opacity = '0.6';
        btn.disabled = true;
    });
    </script>

    <script src="assets/js/draggable-sidebar.js"></script>
    <script src="assets/js/secret-access.js"></script>
</body>
</html>