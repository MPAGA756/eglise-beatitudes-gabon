<?php
/**
 * Mini chargeur de variables d'environnement.
 * - En production (Render, etc.) : les variables sont déjà dans l'environnement système,
 *   ce fichier ne fait rien de spécial, env() lit directement getenv().
 * - En local : si un fichier .env existe à la racine du projet, on le charge une seule fois.
 */

if (!function_exists('env')) {
    function env(string $key, $default = null) {
        static $loaded = false;

        if (!$loaded) {
            $envPath = __DIR__ . '/../.env';
            if (is_file($envPath)) {
                $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                foreach ($lines as $line) {
                    $line = trim($line);
                    if ($line === '' || str_starts_with($line, '#')) {
                        continue;
                    }
                    if (strpos($line, '=') === false) {
                        continue;
                    }
                    [$k, $v] = explode('=', $line, 2);
                    $k = trim($k);
                    $v = trim($v);
                    // Retire les guillemets éventuels
                    $v = trim($v, "\"'");
                    if (getenv($k) === false) {
                        putenv("$k=$v");
                    }
                }
            }
            $loaded = true;
        }

        $value = getenv($key);
        return $value !== false ? $value : $default;
    }
}
