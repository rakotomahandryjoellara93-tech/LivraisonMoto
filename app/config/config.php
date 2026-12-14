<?php
$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: '3306';
$name = getenv('DB_NAME') ?: 'flight_livraison';

return [
    'db_host'    => $host,
    'db_port'    => $port,
    'db_name'    => $name,
    'db_user'    => getenv('DB_USER') ?: 'root',
    'db_pass'    => getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',
    'db_dsn'     => "mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4",
    'views_path' => __DIR__ . '/../views',
    'jours_travail_par_mois' => 25,
];