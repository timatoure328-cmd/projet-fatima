<?php
declare(strict_types=1);

/**
 * Ouvre une connexion PDO vers MySQL.
 * Les variables d'environnement permettent de garder les identifiants hors du code.
 */
function database(): PDO
{
    // Les valeurs après ?: sont utilisées si la variable d'environnement est absente ou vide.
    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $name = getenv('DB_NAME') ?: 'gestion_etudiants';
    $user = getenv('DB_USER') ?: 'root';
    $password = getenv('DB_PASSWORD') ?: '';

    return new PDO("mysql:host={$host};dbname={$name};charset=utf8mb4", $user, $password, [
        // Transforme les erreurs SQL en exceptions afin de pouvoir les traiter dans index.php.
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        // Renvoie chaque résultat sous forme de tableau associatif : ['nom' => '...'].
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        // Demande à MySQL de préparer réellement les requêtes paramétrées.
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}