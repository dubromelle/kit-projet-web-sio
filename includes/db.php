<?php
/**
 * Connexion à la base de données (PDO).
 * Utilisation : $pdo = db();   puis requêtes PRÉPARÉES uniquement.
 */
require_once __DIR__ . '/env.php';

function db(): PDO
{
    static $pdo = null;          // une seule connexion par page
    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            env('DB_HOST', 'localhost'),
            env('DB_PORT', '3306'),
            env('DB_NAME', 'projet')
        );
        try {
            $pdo = new PDO($dsn, env('DB_USER', 'root'), env('DB_PASSWORD', ''), [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            // Ne jamais afficher le détail en production (il révèle l'hôte, l'utilisateur...)
            error_log('Connexion BDD impossible : ' . $e->getMessage());
            http_response_code(500);
            exit(env('APP_ENV') === 'dev'
                ? 'Connexion à la base impossible : ' . htmlspecialchars($e->getMessage())
                : 'Service momentanément indisponible.');
        }
    }
    return $pdo;
}
