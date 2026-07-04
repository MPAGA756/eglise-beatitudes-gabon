<?php
// ============================================================
//  PAGE D'ACCUEIL — Communauté des Béatitudes du Gabon
//  Redesign "Lumière Divine" — Version señor ✦
// ============================================================
require_once 'includes/config.php';
require_once 'includes/check_evenements.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Communauté des Béatitudes du Gabon — Église catholique à Libreville. Rejoignez-nous dans la foi, la prière et la fraternité.">
    <title>Communauté des Béatitudes du Gabon</title>

    <!-- Preload hero image for faster render -->
    <link rel="preload" as="image" href="assets/images/fond-eglise2.jpg">

    <style>
        /* ─── RESET & BASE ─────────────────────────────────── */
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --gold:       #C9A84C;
            --gold-light: #E2C47A;
            --gold-dim:   rgba(201, 168, 76, 0.45);
            --gold-ghost: rgba(201, 168, 76, 0.12);
            --cream:      #F5EFE0;
            --cream-dim:  rgba(245, 239, 224, 0.55);
            --cream-faint:rgba(245, 239, 224, 0.25);
            --dark:       #080402;
            --dark-mid:   #100806;
            --dark-card: rgb(171 115 82 / 72%);
            --font-display: Palatino, 'Palatino Linotype', 'Book Antiqua', Georgia, serif;
        }

        html, body {
            height: 100%;
            background: var(--dark);
            color: var(--cream);
            font-family: var(--font-display);
            overflow-x: hidden;
            cursor: default;
        }

        /* ─── SCROLLBAR ─────────────────────────────────────── */
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: var(--dark); }
        ::-webkit-scrollbar-thumb { background: var(--gold-dim); border-radius: 2px; }

        /* ─── HEADER / NAV ──────────────────────────────────── */
        header {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 48px;
            border-bottom: 1px solid rgba(201, 168, 76, 0.15);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            background: var(--dark-card);
            transition: padding 0.4s ease, background 0.4s ease;
        }

        header.scrolled {
            padding: 14px 48px;
            background: rgba(8, 4, 2, 0.92);
            border-bottom-color: rgba(201, 168, 76, 0.25);
        }

        .nav-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            opacity: 0;
            animation: fadeSlideDown 0.9s ease-out 0.1s forwards;
        }

        .nav-gem {  color: var(--gold);
            font-size: 15px;
            opacity: 1;
             text-shadow:
        0 0 3px rgba(255,255,255,0.4),
        0 0 8px rgba(201,168,76,0.8),
        0 0 18px rgba(201,168,76,0.6); }

        .nav-name {
            color: var(--gold);
            font-size: 15px;
            letter-spacing: 4px;
            text-transform: uppercase;
            opacity: 1;
             text-shadow:
        0 0 3px rgba(255,255,255,0.4),
        0 0 8px rgba(201,168,76,0.8),
        0 0 18px rgba(201,168,76,0.6);

        }

        .nav-admin {
            color: var(--gold-dim);
            font-size: 9px;
            letter-spacing: 3px;
            text-transform: uppercase;
            border: 1px solid var(--gold-dim);
            padding: 8px 20px;
            text-decoration: none;
            border-radius: 1px;
            transition: color 0.35s ease, border-color 0.35s ease, background 0.35s ease;
            opacity: 0;
            animation: fadeSlideDown 0.9s ease-out 0.25s forwards;
        }

        .nav-admin:hover {
            color: var(--gold);
            border-color: var(--gold);
            background: var(--gold-ghost);
        }

        /* ─── HERO ──────────────────────────────────────────── */
        .hero {
            position: relative;
            height: 100vh;
            min-height: 640px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        /* Church photo background */
        .hero-bg {
            position: absolute;
            inset: 0;
            background-image: url('assets/images/fond-eglise2.jpg?v=<?= time() ?>');
            background-size: cover;
            background-position: center;
            opacity: 0.30;
            filter: sepia(55%) saturate(60%);
            transform: scale(1.06);
            transition: transform 8s ease-out;
        }

        .hero-bg.loaded {
            transform: scale(1.0);
        }

        /* Dark atmospheric overlays */
        .hero-ov-top {
            position: absolute;
            inset: 0;
            background: transparent;
        }

        .hero-ov-fade {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                to bottom,
                rgba(8, 4, 2, 0.92) 0%,
                rgba(8, 4, 2, 0.05) 35%,
                rgba(8, 4, 2, 0.05) 65%,
                rgba(8, 4, 2, 0.95) 100%
            );
        }

        /* Particle canvas */
        #particles {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 2;
        }

        /* Vertical light ray — subtle ambiance */
        .light-ray {
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 1px;
            height: 40%;
            background: linear-gradient(to bottom, rgba(201,168,76,0.18), transparent);
            pointer-events: none;
            z-index: 2;
        }

        /* ─── HERO CONTENT ──────────────────────────────────── */
        .hero-content {
            position: relative;
            z-index: 10;
            text-align: center;
            padding: 0 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Founding badge */
        .badge {
            display: inline-block;
            color: var(--gold);
            font-size: 9px;
            letter-spacing: 4px;
            text-transform: uppercase;
            border: 1px solid var(--gold-dim);
            padding: 5px 18px;
            margin-bottom: 28px;
            border-radius: 1px;
            background: var(--gold-ghost);
            opacity: 0;
            animation: fadeSlideDown 1s ease-out 0.4s forwards;
        }

        /* Ornament */
        .ornament {
            color: var(--gold);
            font-size: 22px;
            margin-bottom: 18px;
            opacity: 0;
            animation: fadeSlideDown 1s ease-out 0.6s forwards;
            text-shadow: 0 0 30px rgba(201,168,76,0.4);
        }

        /* Eyebrow text */
        .eyebrow {
            font-style: italic;
            color: rgba(201, 168, 76, 0.65);
            font-size: 14px;
            letter-spacing: 6px;
            text-transform: uppercase;
            margin-bottom: 14px;
            opacity: 4;
            animation: fadeSlideDown 1s ease-out 0.8s forwards;
        }

        /* Main title */
        .main-title {
            font-size: clamp(36px, 6vw, 64px);
            font-weight: 400;
            letter-spacing: clamp(6px, 1.5vw, 14px);
            line-height: 1.15;
            text-transform: uppercase;
            color: var(--cream);
            margin-bottom: 0;
            opacity: 0;
            animation: fadeSlideUp 1.2s ease-out 1s forwards;
        }

        .main-title span {
            display: block;
            color: var(--gold-light);
        }

        /* Gold line separator */
        .gold-separator {
            width: 80px;
            height: 1px;
            background: linear-gradient(to right, transparent, var(--gold), transparent);
            margin: 26px auto;
            opacity: 0;
            animation: fadeIn 1.5s ease-out 1.3s forwards;
        }

        /* Bible verse */
        .verse {
            font-style: italic;
           color: rgba(245,239,224,0.90);
            font-size: clamp(16px, 2vw, 18px);
            letter-spacing: 1.5px;
            max-width: 520px;
            line-height: 1.6;
            margin-bottom: 48px;
            opacity: 0;
            animation: fadeSlideUp 1.2s ease-out 1.4s forwards;
        }

        /* Primary CTA */
        .btn-primary {
            display: inline-block;
            position: relative;
            color: var(--gold);
            font-family: var(--font-display);
            font-size: 10px;
            letter-spacing: 7px;
            text-transform: uppercase;
            text-decoration: none;
            border: 1px solid var(--gold-dim);
            padding: 20px 56px;
            background: var(--dark-card);
            cursor: pointer;
            transition: color 0.4s ease, border-color 0.4s ease, background 0.4s ease, transform 0.3s ease;
            opacity: 0;
            animation: fadeSlideUp 1s ease-out 1.6s forwards;
        }

        /* Corner accents on button */
        .btn-primary::before,
        .btn-primary::after {
            content: '';
            position: absolute;
            width: 10px;
            height: 10px;
            border-color: var(--gold);
            border-style: solid;
            transition: all 0.4s ease;
        }

        .btn-primary::before { top: -2px; left: -2px; border-width: 2px 0 0 2px; }
        .btn-primary::after  { bottom: -2px; right: -2px; border-width: 0 2px 2px 0; }

        .btn-primary:hover {
            color: var(--cream);
            border-color: var(--gold);
            background: rgba(201,168,76,0.18);
            transform: translateY(-2px);
        }

        .btn-primary:hover::before,
        .btn-primary:hover::after {
            width: 14px;
            height: 14px;
            opacity: 1;
        }

        /* Facebook link */
        .fb-link {
            display: inline-block;
            margin-top: 24px;
            color: var(--cream-faint);
            font-style: italic;
            font-size: 13px;
            letter-spacing: 2px;
            text-decoration: none;
            transition: color 0.35s ease;
            opacity: 0;
            animation: fadeIn 2s ease-out 2s forwards;
        }

        .fb-link:hover {
            color: rgba(245,239,224,0.75);
        }

        /* ─── SCROLL INDICATOR ──────────────────────────────── */
        .scroll-indicator {
            position: absolute;
            bottom: 32px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            opacity: 0;
            animation: fadeIn 2s ease-out 2.5s forwards;
        }

        .scroll-label {
            color: var(--gold-dim);
            font-size: 8px;
            letter-spacing: 4px;
            text-transform: uppercase;
        }

        .scroll-line {
            width: 1px;
            height: 40px;
            background: linear-gradient(to bottom, var(--gold-dim), transparent);
            animation: scrollPulse 2s ease-in-out infinite;
        }

        /* ─── BOTTOM STRIP (teaser prochaine section) ───────── */
        .bottom-strip {
            background: var(--dark-card);
            border-top: 1px solid rgba(201,168,76,0.12);
            padding: 20px 48px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .strip-left {
            color: rgba(201,168,76,0.98);
            font-size: 9px;
            letter-spacing: 3px;
            text-transform: uppercase;
            font-style: italic;
        }

        .strip-right {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .strip-right a {
            color: rgba(201,168,76,0.98);
            font-size: 9px;
            letter-spacing: 3px;
            text-transform: uppercase;
            text-decoration: none;
            transition: color 0.3s;

        }

        .strip-right a:hover {
            color: var(--gold);
        }

        .strip-dot {
            width: 3px;
            height: 3px;
            border-radius: 50%;
            background: rgba(201,168,76,0.2);
        }

        /* ─── ANIMATIONS ────────────────────────────────────── */
        @keyframes fadeSlideDown {
            from { opacity: 0; transform: translateY(-18px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to   { opacity: 1; }
        }

        @keyframes scrollPulse {
            0%, 100% { opacity: 0.4; transform: scaleY(1); }
            50%       { opacity: 0.9; transform: scaleY(1.15); }
        }

        /* ─── RESPONSIVE ────────────────────────────────────── */
        @media (max-width: 768px) {
            header {
                padding: 18px 24px;
            }

            header.scrolled {
                padding: 12px 24px;
            }

            .nav-name {
                font-size: 10px;
                letter-spacing: 2.5px;
            }

            .nav-admin {
                font-size: 8px;
                padding: 7px 14px;
                letter-spacing: 2px;
            }

            .eyebrow {
                font-size: 11px;
                letter-spacing: 4px;
            }

            .btn-primary {
                padding: 16px 36px;
                font-size: 9px;
                letter-spacing: 5px;
            }

            .bottom-strip {
                padding: 16px 24px;
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 480px) {
            .badge {
                font-size: 8px;
                letter-spacing: 2.5px;
                padding: 4px 12px;
            }

            .verse {
                font-size: 13px;
            }

            .scroll-indicator {
                display: none;
            }
        }

        /* ─── WELCOME POPUP (première visite) ──────────────────── */
        .welcome-overlay {
            position: fixed;
            inset: 0;
            z-index: 999;
            background: rgba(8, 4, 2, 0.82);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.4s ease;
        }

        .welcome-overlay.show {
            opacity: 1;
            pointer-events: auto;
        }

        .welcome-card {
            position: relative;
            max-width: 420px;
            width: 100%;
            background: linear-gradient(160deg, var(--dark-mid), var(--dark));
            border: 1px solid var(--gold-dim);
            border-radius: 4px;
            padding: 40px 32px 32px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
            transform: translateY(16px) scale(0.97);
            transition: transform 0.4s ease;
        }

        .welcome-overlay.show .welcome-card {
            transform: translateY(0) scale(1);
        }

        .welcome-ornament {
            color: var(--gold);
            font-size: 20px;
            margin-bottom: 16px;
            text-shadow: 0 0 20px rgba(201,168,76,0.5);
        }

        .welcome-title {
            color: var(--cream);
            font-size: 20px;
            letter-spacing: 1px;
            margin-bottom: 14px;
        }

        .welcome-text {
            color: var(--cream-dim);
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 26px;
        }

        .welcome-text strong {
            color: var(--gold-light);
            font-weight: 400;
        }

        .welcome-btn {
            display: inline-block;
            background: var(--gold);
            color: var(--dark);
            border: none;
            padding: 13px 32px;
            font-size: 10px;
            letter-spacing: 3px;
            text-transform: uppercase;
            border-radius: 1px;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .welcome-btn:hover {
            background: var(--gold-light);
            transform: translateY(-2px);
        }

        .welcome-close {
            position: absolute;
            top: 12px;
            right: 14px;
            background: none;
            border: none;
            color: var(--gold-dim);
            font-size: 18px;
            cursor: pointer;
            line-height: 1;
            padding: 6px;
        }

        .welcome-close:hover { color: var(--gold); }
    </style>
</head>
<body>

    <!-- ═══ WELCOME POPUP ═════════════════════════════════════ -->
    <div class="welcome-overlay" id="welcome-overlay">
        <div class="welcome-card">
            <button class="welcome-close" id="welcome-close" aria-label="Fermer">✕</button>
            <div class="welcome-ornament">✦</div>
            <div class="welcome-title">Bienvenue</div>
            <p class="welcome-text">
                Pour découvrir notre communauté, appuyez sur le bouton
                <strong>« Entrer dans la Maison »</strong> ci-dessous.
            </p>
            <button class="welcome-btn" id="welcome-enter">Compris</button>
        </div>
    </div>

    <!-- ═══ HEADER ════════════════════════════════════════════ -->

    <header id="main-header">
        <div class="nav-logo">
            <span class="nav-gem">✦</span>
            <span class="nav-name">Communauté &nbsp;·&nbsp; Béatitudes &nbsp;·&nbsp; Gabon</span>
        </div>
    </header>

    <!-- ═══ HERO ══════════════════════════════════════════════ -->
    <section class="hero" id="hero">
        <!-- Background layers -->
        <div class="hero-bg" id="hero-bg"></div>
        <div class="hero-ov-top"></div>
        <div class="hero-ov-fade"></div>

        <!-- Light ray -->
        <div class="light-ray"></div>

        <!-- Particle canvas -->
        <canvas id="particles"></canvas>

        <!-- Content -->
        <div class="hero-content">
            <div class="badge">Libreville &nbsp;·&nbsp; Gabon &nbsp;·&nbsp; Fondée dans la foi</div>
            <div class="ornament">✦</div>
            <div class="eyebrow">Communauté des</div>
            <h1 class="main-title">
                Béatitudes
                <span>du Gabon</span>
            </h1>
            <div class="gold-separator"></div>
            <p class="verse">
                « Heureux les cœurs purs,<br>car ils verront Dieu »
                <br><small style="font-size:15px;letter-spacing:3px;color:rgba(201,168,76,0.90);">— Matthieu 5, 8</small>
            </p>
            <a href="b7k2" class="btn-primary">Entrer dans la Maison</a>
            <a href="https://www.facebook.com/share/1CCb8x5F7t/?mibextid=wwXIfr"
               target="_blank"
               rel="noopener noreferrer"
               class="fb-link">
                → &nbsp; Rejoindre notre page Facebook
            </a>
        </div>

        <!-- Scroll hint -->
        <div class="scroll-indicator">
            <span class="scroll-label">Découvrir</span>
            <div class="scroll-line"></div>
        </div>
    </section>

    <!-- ═══ BOTTOM STRIP ══════════════════════════════════════ -->
    <div class="bottom-strip">
        <div class="strip-left">
            Communauté catholique des Béatitudes &nbsp;·&nbsp; Libreville, Gabon
        </div>
        <div class="strip-right">
            <a href="b7k2">Accueil</a>
            <div class="strip-dot"></div>
            <a href="https://www.facebook.com/share/1CCb8x5F7t/?mibextid=wwXIfr" target="_blank" rel="noopener">Facebook</a>
        </div>
    </div>

    <!-- ═══ NOËL (conditionnel) ════════════════════════════════ -->
    <?php if ($mode_noel_active): ?>
        <script src="assets/js/noel.js"></script>
    <?php endif; ?>

    <!-- ═══ SCRIPTS ══════════════════════════════════════════ -->
    <script>
    // ── 0. Pop-up de bienvenue (1ère visite uniquement) ────────
    (function () {
        var STORAGE_KEY = 'beatitudes_welcomed';
        var overlay = document.getElementById('welcome-overlay');

        var alreadyVisited = false;
        try { alreadyVisited = !!localStorage.getItem(STORAGE_KEY); } catch (e) { /* stockage indisponible */ }

        function dismiss() {
            overlay.classList.remove('show');
            try { localStorage.setItem(STORAGE_KEY, '1'); } catch (e) { /* ignore */ }
        }

        if (!alreadyVisited) {
            setTimeout(function () { overlay.classList.add('show'); }, 400);
        }

        document.getElementById('welcome-close').addEventListener('click', dismiss);
        document.getElementById('welcome-enter').addEventListener('click', dismiss);
    })();

    // ── 1. Header shrink on scroll ────────────────────────────
    const header = document.getElementById('main-header');
    window.addEventListener('scroll', () => {
        header.classList.toggle('scrolled', window.scrollY > 40);
    }, { passive: true });

    // ── 2. Hero BG slow zoom on load ─────────────────────────
    const heroBg = document.getElementById('hero-bg');
    setTimeout(() => heroBg.classList.add('loaded'), 100);

    // ── 3. Particle system — lumière divine ───────────────────
    (function () {
        const canvas = document.getElementById('particles');
        const ctx    = canvas.getContext('2d');
        const hero   = document.getElementById('hero');

        function resize() {
            canvas.width  = hero.offsetWidth;
            canvas.height = hero.offsetHeight;
        }
        resize();
        window.addEventListener('resize', resize, { passive: true });

        // Particle constructor
        function Particle() { this.reset(true); }

        Particle.prototype.reset = function (initial) {
            this.x     = Math.random() * canvas.width;
            this.y     = initial ? Math.random() * canvas.height : canvas.height + 8;
            this.r     = Math.random() * 2.2 + 0.4;
            this.vy    = Math.random() * 0.75 + 0.25;
            this.vx    = (Math.random() - 0.5) * 0.4;
            this.alpha = Math.random() * 0.55 + 0.08;
            this.decay = Math.random() * 0.0028 + 0.0008;
            this.gold  = Math.random() > 0.42;
        };

        Particle.prototype.tick = function () {
            this.y     -= this.vy;
            this.x     += this.vx;
            this.alpha -= this.decay;
            if (this.alpha <= 0 || this.y < -6) this.reset(false);
        };

        Particle.prototype.draw = function () {
            ctx.save();
            ctx.globalAlpha = this.alpha;
            ctx.fillStyle   = this.gold ? '#D4A84C' : '#F5EFE0';
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.r, 0, Math.PI * 2);
            ctx.fill();
            ctx.restore();
        };

        // Create pool
        var pool = [];
        for (var i = 0; i < 100; i++) pool.push(new Particle());

        // Mouse interaction — gentle repulsion
        var mouseX = -999, mouseY = -999;
        hero.addEventListener('mousemove', function (e) {
            var rect = hero.getBoundingClientRect();
            mouseX = e.clientX - rect.left;
            mouseY = e.clientY - rect.top;
        }, { passive: true });

        hero.addEventListener('mouseleave', function () {
            mouseX = -999; mouseY = -999;
        });

        function applyMouseForce(p) {
            var dx = p.x - mouseX;
            var dy = p.y - mouseY;
            var dist = Math.sqrt(dx * dx + dy * dy);
            if (dist < 90 && dist > 0) {
                var force = (90 - dist) / 90 * 0.35;
                p.vx += (dx / dist) * force;
                p.vy -= (dy / dist) * force * 0.3;
            }
        }

        // Render loop
        function loop() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            for (var i = 0; i < pool.length; i++) {
                applyMouseForce(pool[i]);
                pool[i].tick();
                pool[i].draw();
            }
            requestAnimationFrame(loop);
        }
        loop();
    })();

    // ── 4. Smooth parallax on hero background ─────────────────
    (function () {
        var bg = document.getElementById('hero-bg');
        window.addEventListener('scroll', function () {
            var y = window.scrollY;
            bg.style.transform = 'scale(1.0) translateY(' + (y * 0.25) + 'px)';
        }, { passive: true });
    })();

    // ── 5. Page transition — fade out on CTA click ────────────
    (function () {
        var cta = document.querySelector('.btn-primary');
        if (!cta) return;
        cta.addEventListener('click', function (e) {
            e.preventDefault();
            var href = cta.getAttribute('href');
            document.body.style.transition = 'opacity 0.5s ease';
            document.body.style.opacity    = '0';
            setTimeout(function () { window.location.href = href; }, 500);
        });
    })();
    </script>

    <script src="assets/js/secret-access.js"></script>
</body>
</html>