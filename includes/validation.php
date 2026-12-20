<?php
/**
 * Fonctions de validation des saisies.
 *
 * Ces fonctions n'utilisent ni la base ni la session : elles sont faciles à
 * tester avec PHPUnit (voir tests/ValidationTest.php).
 * Ajoutez ici les fonctions de validation de VOTRE projet, avec leurs tests.
 */

/**
 * Nettoie un texte saisi : supprime les espaces au début et à la fin et
 * remplace les suites d'espaces par un seul espace.
 */
function nettoyer_texte(string $texte): string
{
    return trim(preg_replace('/\s+/u', ' ', $texte));
}

/**
 * Vérifie le nom d'une catégorie.
 * Retourne la liste des erreurs (tableau vide si le nom est valide).
 */
function valider_nom_categorie(string $nom): array
{
    $erreurs = [];
    $nom = nettoyer_texte($nom);
    if ($nom === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    } elseif (mb_strlen($nom) < 2) {
        $erreurs[] = 'Le nom doit contenir au moins 2 caractères.';
    } elseif (mb_strlen($nom) > 50) {
        $erreurs[] = 'Le nom ne doit pas dépasser 50 caractères.';
    }
    return $erreurs;
}

/** Vérifie une adresse électronique. */
function est_email_valide(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Vérifie la robustesse d'un mot de passe (recommandations de la CNIL pour
 * un mot de passe seul : au moins 12 caractères avec majuscule, minuscule,
 * chiffre et caractère spécial).
 */
function est_mot_de_passe_robuste(string $motDePasse): bool
{
    return mb_strlen($motDePasse) >= 12
        && preg_match('/[A-Z]/', $motDePasse)
        && preg_match('/[a-z]/', $motDePasse)
        && preg_match('/[0-9]/', $motDePasse)
        && preg_match('/[^A-Za-z0-9]/', $motDePasse);
}
