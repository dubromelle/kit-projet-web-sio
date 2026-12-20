<?php
/**
 * Socle de sécurité du projet. À inclure en haut de CHAQUE page :
 *     require_once __DIR__ . '/includes/securite.php';      (page à la racine)
 *     require_once __DIR__ . '/../includes/securite.php';   (page dans un dossier)
 *
 * Ce fichier :
 *   - démarre une session sécurisée ;
 *   - fournit e() pour afficher une donnée sans risque (XSS) ;
 *   - fournit les fonctions du jeton CSRF ;
 *   - fournit exiger_connexion() / exiger_role() pour protéger les pages ;
 *   - fournit les messages flash (bandeaux Bootstrap).
 */
require_once __DIR__ . '/db.php';

// ---------------------------------------------------------------------
// 1. Session sécurisée
// ---------------------------------------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_set_cookie_params([
        'lifetime' => 0,          // cookie supprimé à la fermeture du navigateur
        'path'     => '/',
        'secure'   => $https,     // envoyé seulement en HTTPS quand le site est en HTTPS
        'httponly' => true,       // inaccessible au JavaScript (vol de session par XSS)
        'samesite' => 'Lax',      // limite l'envoi du cookie depuis un autre site (CSRF)
    ]);
    session_name('PROJETSESSID');
    session_start();
}

// Déconnexion automatique après 30 minutes d'inactivité
const DUREE_INACTIVITE = 30 * 60;
if (isset($_SESSION['derniere_activite']) && time() - $_SESSION['derniere_activite'] > DUREE_INACTIVITE) {
    $_SESSION = [];
    session_regenerate_id(true);
}
$_SESSION['derniere_activite'] = time();

// ---------------------------------------------------------------------
// 2. Affichage sûr (protection XSS)
//    TOUTE donnée venant de l'utilisateur ou de la base s'affiche avec e().
//    Exemple dans une page :  <?= e($categorie['nom']) ...  (voir admin/categories.php)
// ---------------------------------------------------------------------
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// ---------------------------------------------------------------------
// 3. Jeton CSRF : chaque formulaire POST contient le champ caché produit
//    par champ_csrf(), et chaque traitement POST commence par verifier_csrf();
// ---------------------------------------------------------------------
function jeton_csrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function champ_csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . jeton_csrf() . '">';
}

function verifier_csrf(): void
{
    $recu = $_POST['csrf'] ?? '';
    if (!is_string($recu) || !hash_equals(jeton_csrf(), $recu)) {
        http_response_code(403);
        exit('Requête refusée (jeton de sécurité invalide). Rechargez la page et recommencez.');
    }
}

// ---------------------------------------------------------------------
// 4. Utilisateur connecté et contrôle d'accès
// ---------------------------------------------------------------------
function utilisateur(): ?array
{
    return $_SESSION['utilisateur'] ?? null;
}

function est_connecte(): bool
{
    return utilisateur() !== null;
}

function a_le_role(string $role): bool
{
    return (utilisateur()['role'] ?? null) === $role;
}

/** Redirige vers la page de connexion si personne n'est connecté. */
function exiger_connexion(): void
{
    if (!est_connecte()) {
        message_flash('warning', 'Veuillez vous connecter pour accéder à cette page.');
        rediriger('/connexion.php');
    }
}

/** Refuse l'accès (403) si l'utilisateur n'a pas le rôle demandé. */
function exiger_role(string $role): void
{
    exiger_connexion();
    if (!a_le_role($role)) {
        http_response_code(403);
        exit('Accès refusé : cette page est réservée au rôle « ' . e($role) . ' ».');
    }
}

// ---------------------------------------------------------------------
// 5. Messages flash et redirection
// ---------------------------------------------------------------------
/** $type : success, danger, warning ou info (couleurs Bootstrap). */
function message_flash(string $type, string $texte): void
{
    $_SESSION['flash'][] = ['type' => $type, 'texte' => $texte];
}

function lire_messages_flash(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

function rediriger(string $url): never
{
    header('Location: ' . $url);
    exit;
}
