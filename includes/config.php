<?php
require_once __DIR__ . '/env.php';

// Connexion base de données
// En local : si aucune variable d'environnement n'est définie, on retombe sur les valeurs XAMPP par défaut.
// En production (Render + Aiven, etc.) : définir DB_HOST, DB_USER, DB_PASSWORD, DB_NAME, DB_PORT, DB_SSL
$host     = env('DB_HOST', 'localhost');
$port     = (int) env('DB_PORT', 3306);
$user     = env('DB_USER', 'root');
$password = env('DB_PASSWORD', '');
$dbname   = env('DB_NAME', 'beatitudes');

$conn = mysqli_init();

// Aiven (et la plupart des hébergeurs MySQL cloud) exigent une connexion SSL
if (env('DB_SSL', 'false') === 'true') {
    $conn->ssl_set(null, null, env('DB_CA_CERT', null), null, null);
    $conn->real_connect($host, $user, $password, $dbname, $port, null, MYSQLI_CLIENT_SSL);
} else {
    $conn->real_connect($host, $user, $password, $dbname, $port);
}

// Vérifier la connexion
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

// Encodage UTF-8
$conn->set_charset("utf8mb4");
?>
