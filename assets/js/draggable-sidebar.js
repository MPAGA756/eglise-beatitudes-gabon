/**
 * Barre sociale flottante déplaçable.
 * - Souris (PC) : cliquer-glisser
 * - Tactile (mobile/tablette) : glisser avec le doigt
 * - La position choisie par l'utilisateur est mémorisée (localStorage)
 *   et restaurée à la prochaine visite.
 * - Un simple clic (sans glisser) ouvre toujours le lien normalement.
 */
(function () {
    var sidebar = document.getElementById('social-sidebar');
    if (!sidebar) return;

    var STORAGE_KEY = 'beatitudes_social_sidebar_pos';
    var DRAG_THRESHOLD = 6; // px avant de considérer que c'est un glissement, pas un clic

    var dragging = false;
    var moved = false;
    var startX = 0, startY = 0;
    var startLeft = 0, startTop = 0;

    function clamp(value, min, max) {
        return Math.min(Math.max(value, min), max);
    }

    function lockCurrentPosition() {
        var rect = sidebar.getBoundingClientRect();
        sidebar.style.position = 'fixed';
        sidebar.style.left = rect.left + 'px';
        sidebar.style.top = rect.top + 'px';
        sidebar.style.right = 'auto';
        sidebar.style.bottom = 'auto';
        sidebar.style.transform = 'none';
        return rect;
    }

    function applyPosition(left, top) {
        var w = sidebar.offsetWidth;
        var h = sidebar.offsetHeight;
        var maxLeft = window.innerWidth - w - 4;
        var maxTop = window.innerHeight - h - 4;

        left = clamp(left, 4, Math.max(4, maxLeft));
        top = clamp(top, 4, Math.max(4, maxTop));

        sidebar.style.left = left + 'px';
        sidebar.style.top = top + 'px';
        return { left: left, top: top };
    }

    // ── Restaurer une position sauvegardée ─────────────────────
    try {
        var saved = JSON.parse(localStorage.getItem(STORAGE_KEY) || 'null');
        if (saved && typeof saved.left === 'number' && typeof saved.top === 'number') {
            sidebar.style.position = 'fixed';
            sidebar.style.right = 'auto';
            sidebar.style.bottom = 'auto';
            sidebar.style.transform = 'none';
            applyPosition(saved.left, saved.top);
        }
    } catch (e) { /* stockage indisponible, on garde la position par défaut */ }

    function onPointerDown(e) {
        // Clic droit ou multi-touch : on ignore
        if (e.button !== undefined && e.button !== 0) return;

        dragging = true;
        moved = false;

        var rect = lockCurrentPosition();
        startLeft = rect.left;
        startTop = rect.top;
        startX = e.clientX;
        startY = e.clientY;

        sidebar.classList.add('dragging');

        try { sidebar.setPointerCapture(e.pointerId); } catch (err) { /* ignore */ }
    }

    function onPointerMove(e) {
        if (!dragging) return;

        var dx = e.clientX - startX;
        var dy = e.clientY - startY;

        if (!moved && (Math.abs(dx) > DRAG_THRESHOLD || Math.abs(dy) > DRAG_THRESHOLD)) {
            moved = true;
        }

        if (moved) {
            applyPosition(startLeft + dx, startTop + dy);
        }
    }

    function onPointerUp(e) {
        if (!dragging) return;
        dragging = false;
        sidebar.classList.remove('dragging');

        if (moved) {
            // On a réellement glissé : mémoriser la position, bloquer le clic qui suit
            var rect = sidebar.getBoundingClientRect();
            try {
                localStorage.setItem(STORAGE_KEY, JSON.stringify({ left: rect.left, top: rect.top }));
            } catch (err) { /* ignore */ }

            var blockNextClick = function (ev) {
                ev.preventDefault();
                ev.stopPropagation();
            };
            sidebar.addEventListener('click', blockNextClick, { capture: true, once: true });
        }

        moved = false;
    }

    sidebar.addEventListener('pointerdown', onPointerDown);
    sidebar.addEventListener('pointermove', onPointerMove);
    sidebar.addEventListener('pointerup', onPointerUp);
    sidebar.addEventListener('pointercancel', onPointerUp);

    // Reclamp si la fenêtre est redimensionnée / rotation d'écran
    window.addEventListener('resize', function () {
        var rect = sidebar.getBoundingClientRect();
        if (sidebar.style.left) {
            applyPosition(rect.left, rect.top);
        }
    });
})();
