#!/bin/bash
set -e

# Render fournit le port à écouter via la variable d'environnement $PORT.
# Par défaut (test local sans Render), on utilise 10000.
PORT="${PORT:-10000}"

sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/\*:80/*:${PORT}/" /etc/apache2/sites-enabled/000-default.conf

exec apache2-foreground
