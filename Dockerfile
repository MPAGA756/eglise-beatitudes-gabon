FROM php:8.3-apache

# ── Extensions PHP nécessaires ───────────────────────────────────────
# - mysqli / pdo_mysql : connexion à la base de données (Aiven)
# - gd                 : compression/redimensionnement des images uploadées
RUN apt-get update && apt-get install -y \
        libpng-dev \
        libjpeg-dev \
        libwebp-dev \
        libfreetype6-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp --with-freetype \
    && docker-php-ext-install -j"$(nproc)" gd mysqli pdo pdo_mysql \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# ── Modules Apache nécessaires ────────────────────────────────────────
# rewrite : indispensable pour le .htaccess (routes codées, sécurité)
# headers : pour les en-têtes de sécurité définis dans le .htaccess
RUN a2enmod rewrite headers

# ── Autoriser le .htaccess à s'appliquer (AllowOverride All) ─────────
# Par défaut, l'image officielle PHP-Apache interdit les .htaccess.
RUN { \
        echo '<Directory /var/www/html>'; \
        echo '    AllowOverride All'; \
        echo '    Require all granted'; \
        echo '</Directory>'; \
    } > /etc/apache2/conf-available/z-allow-override.conf \
    && a2enconf z-allow-override

# ── Copier le code du site ────────────────────────────────────────────
COPY . /var/www/html/

# ── Permissions du dossier uploads (écriture nécessaire) ──────────────
RUN chown -R www-data:www-data /var/www/html/uploads \
    && chmod -R 755 /var/www/html/uploads

# ── Script de démarrage (Render fournit le port via $PORT) ───────────
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

EXPOSE 10000
CMD ["docker-entrypoint.sh"]
