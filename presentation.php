<?php
// ============================================================
//  PRÉSENTATION — Communauté des Béatitudes du Gabon
//  Redesign "Lumière Divine" — presentation.php señor ✦
// ============================================================
require_once 'includes/config.php';
require_once 'includes/check_evenements.php';

$result       = $conn->query("SELECT * FROM presentation LIMIT 1");
$presentation = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Présentation de la Communauté des Béatitudes du Gabon — Histoire, spiritualité et charisme.">
    <title>Présentation — Communauté des Béatitudes du Gabon</title>

    <style>
        /* ─── RESET & BASE ─────────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --gold:        #C9A84C;
            --gold-light:  #E2C47A;
            --gold-dim:    rgba(201, 168, 76, 0.42);
            --gold-ghost:  rgba(201, 168, 76, 0.09);
            --cream:       #F5EFE0;
            --cream-dim:   rgba(245, 239, 224, 0.55);
            --cream-faint: rgba(245, 239, 224, 0.18);
            --dark:        #080402;
            --dark-mid:    #0e0704;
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

        /* ─── FIXED BG ──────────────────────────────────────── */
        .bg-fixed {
            position: fixed;
            inset: 0;
            z-index: 0;
            background: radial-gradient(ellipse at 20% 40%, rgba(40, 22, 8, 0.9) 0%, var(--dark) 70%);
        }

        /* Subtle gold grain texture via pseudo */
        .bg-fixed::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(circle at 80% 10%, rgba(201,168,76,0.06) 0%, transparent 50%),
                radial-gradient(circle at 10% 90%, rgba(201,168,76,0.04) 0%, transparent 40%);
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
            background: rgba(8, 4, 2, 0.62);
            transition: padding 0.4s ease, background 0.4s ease;
        }

        header.scrolled {
            padding: 14px 48px;
            background: rgba(8, 4, 2, 0.95);
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .nav-gem  { color: var(--gold); font-size: 13px; }
        .nav-name {
            color: var(--gold);
            font-size: 10px;
            letter-spacing: 4px;
            text-transform: uppercase;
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
            padding-top: 110px;
            padding-bottom: 80px;
        }

        /* ─── PAGE HEADER STRIP ─────────────────────────────── */
        .page-hero {
            text-align: center;
            padding: 60px 24px 50px;
            border-bottom: 1px solid rgba(201,168,76,0.1);
            margin-bottom: 70px;
            position: relative;
            opacity: 0;
            animation: fadeUp 1s ease-out 0.2s forwards;
        }

        .ph-eyebrow {
            color: var(--gold-dim);
            font-style: italic;
            font-size: 12px;
            letter-spacing: 6px;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .ph-title {
            color: var(--cream);
            font-size: clamp(28px, 4vw, 48px);
            font-weight: 400;
            letter-spacing: 9px;
            text-transform: uppercase;
            margin-bottom: 22px;
        }

        .ph-title span { color: var(--gold-light); }

        .ph-sep {
            width: 70px;
            height: 1px;
            background: linear-gradient(to right, transparent, var(--gold), transparent);
            margin: 0 auto 22px;
        }

        .ph-verse {
            font-style: italic;
            color: var(--cream-dim);
            font-size: 15px;
            letter-spacing: 1.5px;
        }

        /* ─── HERO IMAGE ─────────────────────────────────────── */
        .hero-image-wrap {
            max-width: 880px;
            margin: 0 auto 70px;
            padding: 0 40px;
            opacity: 0;
            animation: fadeUp 1s ease-out 0.5s forwards;
        }

        .hero-image-frame {
            position: relative;
            border: 1px solid rgba(201,168,76,0.25);
            padding: 8px;
            background: rgba(12,7,4,0.6);
        }

        .hero-image-frame::before,
        .hero-image-frame::after {
            content: '';
            position: absolute;
            width: 18px;
            height: 18px;
            border-color: var(--gold);
            border-style: solid;
            opacity: 0.55;
        }

        .hero-image-frame::before { top: -3px; left: -3px; border-width: 2px 0 0 2px; }
        .hero-image-frame::after  { bottom: -3px; right: -3px; border-width: 0 2px 2px 0; }

        .hero-image-frame img {
            display: block;
            width: 100%;
            max-height: 440px;
            object-fit: cover;
            filter: sepia(20%) saturate(70%) brightness(0.88);
            transition: filter 0.8s ease;
        }

        .hero-image-frame:hover img {
            filter: sepia(5%) saturate(90%) brightness(0.96);
        }

        /* ─── CONTENT LAYOUT ────────────────────────────────── */
        .content-wrap {
            max-width: 860px;
            margin: 0 auto;
            padding: 0 40px;
        }

        /* ─── RICH TEXT RENDERER ────────────────────────────── */
        /*
            The admin saves plain text with line breaks.
            We detect heading patterns (ALL CAPS lines) and
            render them distinctively via JS after load.
        */

        .presentation-body {
            opacity: 0;
            animation: fadeUp 1s ease-out 0.7s forwards;
        }

        /* Headings — injected by JS */
        .pres-h2 {
            color: var(--gold);
            font-size: 13px;
            letter-spacing: 6px;
            text-transform: uppercase;
            margin: 56px 0 10px;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .pres-h2::before {
            content: '';
            display: block;
            width: 24px;
            height: 1px;
            background: var(--gold-dim);
            flex-shrink: 0;
        }

        .pres-h2::after {
            content: '';
            display: block;
            flex: 1;
            height: 1px;
            background: linear-gradient(to right, var(--gold-dim), transparent);
        }

        /* Sub-headings (e.g. "Historique") */
        .pres-h3 {
            color: var(--gold-light);
            font-size: 17px;
            font-weight: 400;
            letter-spacing: 3px;
            margin: 36px 0 10px;
            padding-left: 14px;
            border-left: 2px solid var(--gold-dim);
        }

        /* Body paragraphs */
        .pres-p {
            color: var(--cream-dim);
            font-size: 16px;
            line-height: 1.95;
            letter-spacing: 0.3px;
            margin-bottom: 18px;
            text-align: justify;
        }

        /* Highlight box — for schedule / hours */
        .pres-highlight {
            border: 1px solid rgba(201,168,76,0.22);
            background: rgba(20, 12, 5, 0.65);
            padding: 28px 32px;
            margin: 28px 0;
            position: relative;
        }

        .pres-highlight::before {
            content: '✦';
            position: absolute;
            top: -10px;
            left: 50%;
            transform: translateX(-50%);
            color: var(--gold);
            font-size: 12px;
            background: var(--dark);
            padding: 0 10px;
        }

        .pres-highlight .pres-p {
            margin-bottom: 8px;
        }

        /* Stats strip */
        .stats-strip {
            display: flex;
            gap: 2px;
            margin: 50px 0;
            flex-wrap: wrap;
        }

        .stat-block {
            flex: 1;
            min-width: 140px;
            background: rgba(16,8,4,0.7);
            border: 1px solid rgba(201,168,76,0.15);
            padding: 24px 20px;
            text-align: center;
        }

        .stat-num {
            color: var(--gold);
            font-size: 28px;
            letter-spacing: 2px;
            margin-bottom: 6px;
        }

        .stat-label {
            color: var(--cream-dim);
            font-size: 10px;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        /* Realités d'alliance tags */
        .realites-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 18px 0 32px;
        }

        .realite-tag {
            border: 1px solid var(--gold-dim);
            color: var(--gold);
            font-size: 10px;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            padding: 8px 18px;
            background: var(--gold-ghost);
            transition: all 0.3s;
        }

        .realite-tag:hover {
            background: rgba(201,168,76,0.18);
            border-color: var(--gold);
        }

        /* ─── FOOTER ────────────────────────────────────────── */
        footer {
            position: relative;
            z-index: 10;
            background: rgba(8,4,2,0.96);
            border-top: 1px solid rgba(201,168,76,0.1);
            padding: 36px 48px;
            text-align: center;
        }

        .footer-copy {
            color: rgba(201,168,76,0.28);
            font-size: 9px;
            letter-spacing: 3px;
            text-transform: uppercase;
            font-style: italic;
        }

        /* ─── ANIMATIONS ────────────────────────────────────── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ─── RESPONSIVE ────────────────────────────────────── */
        @media (max-width: 768px) {
            header { padding: 18px 20px; }
            header.scrolled { padding: 12px 20px; }
            .nav-name { font-size: 8px; letter-spacing: 2px; }
            .hero-image-wrap,
            .content-wrap { padding: 0 20px; }
            .pres-highlight { padding: 20px 18px; }
            .stats-strip { gap: 1px; }
            .stat-block { min-width: 120px; padding: 18px 14px; }
            .stat-num { font-size: 22px; }
        }

        @media (max-width: 480px) {
            .ph-title { letter-spacing: 5px; }
            .pres-h2  { font-size: 11px; letter-spacing: 4px; }
            .pres-p   { font-size: 15px; }
        }
    </style>
</head>
<body>

    <div class="bg-fixed"></div>

    <!-- ═══ HEADER ════════════════════════════════════════════ -->
    <header id="main-header">
        <a href="b7k2" class="nav-left">
            <span class="nav-gem">✦</span>
            <span class="nav-name">Béatitudes &nbsp;·&nbsp; Gabon</span>
        </a>
        <div class="nav-right">
            <a href="b7k2" class="nav-back">← Retour</a>
        </div>
    </header>

    <!-- ═══ PAGE ══════════════════════════════════════════════ -->
    <main class="page">

        <!-- Page header -->
        <div class="page-hero">
            <div class="ph-eyebrow">Qui sommes-nous</div>
            <h1 class="ph-title">
                <?= htmlspecialchars($presentation['titre'] ?? 'Présentation') ?>
            </h1>
            <div class="ph-sep"></div>
            <p class="ph-verse">« Heureux les cœurs purs, car ils verront Dieu » — Mt 5, 8</p>
        </div>

        <!-- Stats strip -->
        <div class="content-wrap">
            <div class="stats-strip" style="opacity:0;animation:fadeUp 1s ease-out 0.4s forwards">
                <div class="stat-block">
                    <div class="stat-num">+30</div>
                    <div class="stat-label">Pays dans le monde</div>
                </div>
                <div class="stat-block">
                    <div class="stat-num">+50</div>
                    <div class="stat-label">Maisons sur tous les continents</div>
                </div>
                <div class="stat-block">
                    <div class="stat-num">+800</div>
                    <div class="stat-label">Membres en 2018</div>
                </div>
                <div class="stat-block">
                    <div class="stat-num">1973</div>
                    <div class="stat-label">Fondée en France</div>
                </div>
            </div>
        </div>

        <!-- Hero image -->
        <?php if (!empty($presentation['image'])): ?>
        <div class="hero-image-wrap">
            <div class="hero-image-frame">
                <img
                    src="uploads/<?= htmlspecialchars($presentation['image']) ?>"
                    alt="Communauté des Béatitudes du Gabon"
                >
            </div>
        </div>
        <?php endif; ?>

        <!-- Main text content -->
        <div class="content-wrap">
            <div class="presentation-body" id="presentation-body">
                <?php
                /*
                 * Render the raw DB text.
                 * We output each line into a data attribute,
                 * then the JS below does the semantic rendering.
                 */
                $raw = $presentation['texte'] ?? '';
                ?>
                <div id="raw-text" style="display:none;" data-text="<?= htmlspecialchars($raw) ?>"></div>
                <div id="rendered-text"></div>
            </div>
        </div>

    </main>

    <!-- ═══ FOOTER ════════════════════════════════════════════ -->
    <footer>
        <div class="footer-copy">© 2026 Communauté des Béatitudes du Gabon</div>
    </footer>

    <?php if ($mode_noel_active): ?>
        <script src="assets/js/noel.js"></script>
    <?php endif; ?>

    <!-- ═══ SCRIPTS ══════════════════════════════════════════ -->
    <script>
    // ── 1. Header shrink ──────────────────────────────────────
    const header = document.getElementById('main-header');
    window.addEventListener('scroll', () => {
        header.classList.toggle('scrolled', window.scrollY > 40);
    }, { passive: true });

    // ── 2. Smart text renderer ────────────────────────────────
    // Detects all-caps lines as section headings and renders
    // the text with proper visual hierarchy.
    (function () {
        const raw      = document.getElementById('raw-text').dataset.text;
        const target   = document.getElementById('rendered-text');

        if (!raw.trim()) { target.innerHTML = '<p class="pres-p" style="color:var(--cream-faint);font-style:italic;">Contenu à venir…</p>'; return; }

        const lines    = raw.split('\n');
        let   html     = '';
        let   inBlock  = false; // inside a highlight box (schedule)

        // Detect if a line is a SECTION HEADING (mostly uppercase, no punctuation)
        function isMajorHeading(line) {
            const t = line.trim();
            if (t.length < 4) return false;
            const uppers = (t.match(/[A-ZÀÂÉÈÊËÎÏÔÙÛÜ]/g) || []).length;
            const letters = (t.match(/[a-zA-ZÀ-ÿ]/g) || []).length;
            return letters > 0 && (uppers / letters) > 0.7 && t.length < 90;
        }

        // Detect sub-headings like "Historique" or single capitalized short lines
        function isSubHeading(line) {
            const t = line.trim();
            if (t.length < 3 || t.length > 50) return false;
            return /^[A-ZÀÂÉÈÊËÎÏÔÙÛÜ][a-zA-Zà-ÿ\s''-]+$/.test(t) && t.split(' ').length <= 5;
        }

        // Detect schedule lines (contain "h" surrounded by digits)
        function isScheduleLine(line) {
            return /\d\s*h\s*\d{0,2}/i.test(line);
        }

        // Known realités — render as tag cloud
        const realites = [
            "Les Amis de l'Agneau",
            "La Communion Marie Reine de la Paix",
            "Le groupe Pentecôte",
            "Le groupe Flamme d'Amour",
            "Les disciples de l'Agneau",
            "Les Enfants de la Divine Miséricorde"
        ];

        let i = 0;
        while (i < lines.length) {
            const line    = lines[i];
            const trimmed = line.trim();

            // Empty line — close highlight if open
            if (!trimmed) {
                if (inBlock) { html += '</div>'; inBlock = false; }
                i++;
                continue;
            }

            // Check for realités block marker
            if (trimmed.toUpperCase().includes('REALITES D\'ALLIANCE') || trimmed.toUpperCase().includes('RÉALITÉS D\'ALLIANCE')) {
                if (inBlock) { html += '</div>'; inBlock = false; }
                html += '<div class="pres-h2">' + escHtml(trimmed) + '</div>';
                // Output tag cloud for next few lines
                html += '<div class="realites-grid">';
                realites.forEach(r => {
                    html += '<div class="realite-tag">' + escHtml(r) + '</div>';
                });
                html += '</div>';
                // Skip lines that list them manually
                while (i < lines.length && i < lines.indexOf(line) + 12) { i++; }
                continue;
            }

            // Major section heading
            if (isMajorHeading(trimmed)) {
                if (inBlock) { html += '</div>'; inBlock = false; }
                html += '<div class="pres-h2">' + escHtml(trimmed) + '</div>';
                i++;
                continue;
            }

            // Sub-heading
            if (isSubHeading(trimmed)) {
                if (inBlock) { html += '</div>'; inBlock = false; }
                html += '<div class="pres-h3">' + escHtml(trimmed) + '</div>';
                i++;
                continue;
            }

            // Schedule / horaire line — open highlight box
            if (isScheduleLine(trimmed)) {
                if (!inBlock) {
                    html += '<div class="pres-highlight">';
                    inBlock = true;
                }
                html += '<p class="pres-p">' + escHtml(trimmed) + '</p>';
                i++;
                continue;
            }

            // Normal paragraph
            if (inBlock) { html += '</div>'; inBlock = false; }
            html += '<p class="pres-p">' + escHtml(trimmed) + '</p>';
            i++;
        }

        if (inBlock) html += '</div>';

        target.innerHTML = html;

        function escHtml(s) {
            return s
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }
    })();

    // ── 3. Fade-in sections on scroll ────────────────────────
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                e.target.style.opacity   = '1';
                e.target.style.transform = 'translateY(0)';
                observer.unobserve(e.target);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.pres-h2, .pres-h3, .pres-p, .pres-highlight, .realites-grid').forEach(el => {
        el.style.opacity   = '0';
        el.style.transform = 'translateY(14px)';
        el.style.transition = 'opacity 0.7s ease, transform 0.7s ease';
        observer.observe(el);
    });
    </script>

    <script src="assets/js/secret-access.js"></script>
</body>
</html>