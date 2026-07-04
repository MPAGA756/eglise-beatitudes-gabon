/**
 * Accès admin discret.
 *
 * Méthode principale : appuis successifs sur le texte du logo ("Béatitudes")
 *   - Sur un appareil tactile (mobile/tablette) : 5 tapotements rapprochés
 *   - Sur un ordinateur (souris) : 3 clics rapprochés
 *
 * Méthode de secours (desktop) : Ctrl + Alt + A (Cmd + Alt + A sur Mac)
 *
 * Note technique : sur les pages où le logo est un lien de navigation
 * (ex: "Béatitudes" -> retour à l'accueil), chaque clic est d'abord
 * intercepté pour être compté. Si la série d'appuis n'atteint pas le
 * seuil requis dans un court délai, la navigation normale du lien est
 * exécutée avec un léger délai (~600 ms) — le logo continue donc de
 * fonctionner comme avant pour un simple clic isolé.
 *
 * Le chemin utilisé est relatif ("admin/login") et non absolu
 * ("/admin/login"), pour fonctionner aussi bien à la racine d'un domaine
 * qu'en sous-dossier (ex: http://localhost/eglise-site3/).
 */
(function () {
    var ADMIN_PATH = 'admin/login.php';
    var RESET_DELAY = 650; // ms de tolérance entre deux appuis consécutifs

    function isTouchDevice() {
        return ('ontouchstart' in window) || (navigator.maxTouchPoints > 0);
    }

    function goToAdmin() {
        window.location.href = ADMIN_PATH;
    }

    // ── Méthode principale : appuis successifs sur le logo ─────────────
    var triggers = document.querySelectorAll('.nav-name');

    triggers.forEach(function (el) {
        var requiredHits = isTouchDevice() ? 5 : 3;
        var hitCount = 0;
        var resetTimer = null;
        var parentLink = el.closest('a');

        el.addEventListener('click', function (e) {
            if (parentLink) {
                e.preventDefault();
            }

            hitCount++;
            clearTimeout(resetTimer);

            if (hitCount >= requiredHits) {
                hitCount = 0;
                goToAdmin();
                return;
            }

            resetTimer = setTimeout(function () {
                // Série trop lente : on considère que c'était un clic normal,
                // donc on laisse le lien du logo faire son travail habituel.
                if (parentLink) {
                    window.location.href = parentLink.getAttribute('href');
                }
                hitCount = 0;
            }, RESET_DELAY);
        });
    });

    // ── Méthode de secours : raccourci clavier (desktop) ────────────────
    document.addEventListener('keydown', function (e) {
        var isMac = navigator.platform.toUpperCase().indexOf('MAC') >= 0;
        var modifierOk = isMac ? e.metaKey : e.ctrlKey;

        if (modifierOk && e.altKey && (e.key === 'a' || e.key === 'A')) {
            e.preventDefault();
            goToAdmin();
        }
    });
})();
