<?php
/** Déconnexion : uniquement en POST avec jeton CSRF. */
require_once __DIR__ . '/includes/securite.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    rediriger('/');
}
verifier_csrf();

$_SESSION = [];
session_regenerate_id(true);
message_flash('info', 'Vous êtes déconnecté.');
rediriger('/connexion.php');
