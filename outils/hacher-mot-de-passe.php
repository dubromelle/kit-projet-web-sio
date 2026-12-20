<?php
/**
 * Calcule le hash d'un mot de passe, pour créer un compte ou remplacer un mot
 * de passe de démonstration avant la mise en production.
 *
 *   docker compose exec web php outils/hacher-mot-de-passe.php 'MonMotDePasse!2026'
 *
 * Puis, dans phpMyAdmin :
 *   UPDATE utilisateurs SET mot_de_passe = '<hash affiché>' WHERE identifiant = 'admin.demo';
 *
 * Le mot de passe en clair ne s'écrit nulle part : ni dans le dépôt, ni sur Teams, ni dans une IA.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
if ($argc !== 2) {
    fwrite(STDERR, "Utilisation : php outils/hacher-mot-de-passe.php 'MotDePasse'\n");
    exit(1);
}
echo password_hash($argv[1], PASSWORD_DEFAULT), PHP_EOL;
