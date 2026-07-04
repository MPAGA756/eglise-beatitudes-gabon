// ========================================
// EFFET NEIGE DE NOËL AVEC ACCUMULATION
// ========================================

(function() {
    'use strict';

    // Configuration
    const config = {
        snowflakeCount: 50, // Nombre de flocons
        snowSpeed: 1, // Vitesse de chute
        musicVolume: 0.3 // Volume de la musique (0 à 1)
    };

    // Créer le conteneur de neige
    const snowContainer = document.createElement('div');
    snowContainer.id = 'snow-container';
    snowContainer.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 9999;
        overflow: hidden;
    `;
    document.body.appendChild(snowContainer);

    // Style pour les flocons
    const style = document.createElement('style');
    style.textContent = `
        .snowflake {
            position: absolute;
            color: #fff;
            font-size: 1em;
            text-shadow: 0 0 5px rgba(255,255,255,0.8);
            animation: fall linear infinite;
            pointer-events: none;
        }

        @keyframes fall {
            to {
                transform: translateY(100vh);
            }
        }

        /* Style pour la neige accumulée */
        .snow-accumulation {
            position: relative;
        }

        .snow-accumulation::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            right: 0;
            height: 8px;
            background: linear-gradient(to bottom, rgba(255,255,255,0.9), rgba(255,255,255,0.6));
            border-radius: 50% 50% 0 0;
            pointer-events: none;
            z-index: 10;
        }

        /* Neige sur les cartes et boutons */
        .group-card.snow-accumulation::after,
        .option-card.snow-accumulation::after,
        .media-card.snow-accumulation::after,
        .photo-card.snow-accumulation::after,
        .video-card.snow-accumulation::after,
        button.snow-accumulation::after,
        a.btn.snow-accumulation::after {
            height: 10px;
            border-radius: 8px 8px 0 0;
        }

        /* Animation pour l'apparition de la neige accumulée */
        .snow-accumulation::after {
            animation: snowPile 2s ease-out forwards;
        }

        @keyframes snowPile {
            from {
                height: 0px;
                opacity: 0;
            }
            to {
                height: 8px;
                opacity: 1;
            }
        }
    `;
    document.head.appendChild(style);

    // Créer les flocons
    function createSnowflake() {
        const snowflake = document.createElement('div');
        snowflake.classList.add('snowflake');
        snowflake.textContent = '❄';
        
        // Position horizontale aléatoire
        const startX = Math.random() * window.innerWidth;
        snowflake.style.left = startX + 'px';
        snowflake.style.top = '-20px';
        
        // Taille aléatoire
        const size = Math.random() * 0.8 + 0.5;
        snowflake.style.fontSize = size + 'em';
        
        // Durée de chute aléatoire
        const duration = Math.random() * 10 + 8;
        snowflake.style.animationDuration = duration + 's';
        
        // Délai aléatoire
        const delay = Math.random() * 5;
        snowflake.style.animationDelay = delay + 's';
        
        // Légère dérive horizontale
        const drift = (Math.random() - 0.5) * 100;
        snowflake.style.animationName = 'fall-' + Math.random().toString(36).substr(2, 9);
        
        // Créer une animation unique avec dérive
        const driftAnimation = `
            @keyframes ${snowflake.style.animationName} {
                to {
                    transform: translateY(100vh) translateX(${drift}px) rotate(360deg);
                }
            }
        `;
        style.textContent += driftAnimation;
        
        snowContainer.appendChild(snowflake);
        
        // Supprimer le flocon après l'animation
        setTimeout(() => {
            snowflake.remove();
            createSnowflake(); // Créer un nouveau flocon
        }, (duration + delay) * 1000);
    }

    // Ajouter l'effet d'accumulation sur les éléments
    function addSnowAccumulation() {
        // Sélecteurs des éléments où la neige doit s'accumuler
        const selectors = [
            '.group-card',
            '.option-card',
            '.media-card',
            '.photo-card',
            '.video-card',
            '.container',
            'button',
            'a.btn',
            '.card',
            '.event-card'
        ];

        selectors.forEach(selector => {
            const elements = document.querySelectorAll(selector);
            elements.forEach((element, index) => {
                // Ajouter la classe avec un délai progressif
                setTimeout(() => {
                    element.classList.add('snow-accumulation');
                }, index * 200);
            });
        });
    }

    // Lancer la musique de Noël
    function playChristmasMusic() {
        // Vérifier si la musique est déjà en cours dans une autre fenêtre/onglet
        const musicState = sessionStorage.getItem('christmasMusicPlaying');
        const musicTime = parseFloat(sessionStorage.getItem('christmasMusicTime') || '0');
        
        const audio = document.createElement('audio');
        audio.id = 'christmas-music';
        audio.loop = true;
        audio.volume = config.musicVolume;
        audio.src = 'assets/audio/noel.mp3';
        
        // Restaurer la position de lecture
        if (musicTime > 0) {
            audio.currentTime = musicTime;
        }
        
        // Sauvegarder la position toutes les secondes
        setInterval(() => {
            if (!audio.paused) {
                sessionStorage.setItem('christmasMusicTime', audio.currentTime.toString());
                sessionStorage.setItem('christmasMusicPlaying', 'true');
            }
        }, 1000);
        
        // Ajouter un bouton de contrôle de la musique
        const musicControl = document.createElement('div');
        musicControl.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 10000;
            background: rgba(255,255,255,0.9);
            padding: 10px 15px;
            border-radius: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            cursor: pointer;
            font-size: 20px;
            transition: transform 0.3s;
        `;
        
        // Vérifier l'état précédent
        const wasMuted = sessionStorage.getItem('christmasMusicMuted') === 'true';
        musicControl.textContent = wasMuted ? '🔇' : '🔊';
        musicControl.title = 'Couper/Activer la musique';
        
        let isPlaying = !wasMuted;
        
        musicControl.addEventListener('click', () => {
            if (isPlaying) {
                audio.pause();
                musicControl.textContent = '🔇';
                isPlaying = false;
                sessionStorage.setItem('christmasMusicMuted', 'true');
                sessionStorage.setItem('christmasMusicPlaying', 'false');
            } else {
                audio.play();
                musicControl.textContent = '🔊';
                isPlaying = true;
                sessionStorage.setItem('christmasMusicMuted', 'false');
                sessionStorage.setItem('christmasMusicPlaying', 'true');
            }
        });
        
        musicControl.addEventListener('mouseenter', () => {
            musicControl.style.transform = 'scale(1.1)';
        });
        
        musicControl.addEventListener('mouseleave', () => {
            musicControl.style.transform = 'scale(1)';
        });
        
        document.body.appendChild(audio);
        document.body.appendChild(musicControl);
        
        // Lancer automatiquement si ce n'était pas en mode muet
        if (!wasMuted) {
            audio.play().catch(() => {
                console.log('Autoplay bloqué - Cliquez sur le bouton pour activer la musique');
                musicControl.textContent = '🔇';
                sessionStorage.setItem('christmasMusicMuted', 'true');
            });
        }
        
        audio.addEventListener('play', () => {
            isPlaying = true;
            musicControl.textContent = '🔊';
            sessionStorage.setItem('christmasMusicPlaying', 'true');
        });
        
        audio.addEventListener('pause', () => {
            isPlaying = false;
            sessionStorage.setItem('christmasMusicPlaying', 'false');
        });
        
        // Nettoyer au déchargement de la page
        window.addEventListener('beforeunload', () => {
            if (!audio.paused) {
                sessionStorage.setItem('christmasMusicTime', audio.currentTime.toString());
            }
        });
    }

    // Initialiser tout
    function init() {
      
        
       
        
        // Lancer la musique
        playChristmasMusic();
    }

    // Démarrer quand la page est chargée
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();