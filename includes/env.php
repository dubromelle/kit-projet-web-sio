<?php
/**
 * Lecture du fichier .env (production).
 *
 * En local, Docker fournit déjà les variables (docker-compose.yml) : le fichier
 * .env n'existe pas et cette fonction ne fait rien.
 * En production (InfinityFree), le fichier .env est déposé à la main sur le
 * serveur et n'est JAMAIS dans le dépôt GitHub.
 *
 * Une variable déjà définie n'est jamais remplacée.
 */
function charger_env(string $fichier): void
{
    if (!is_readable($fichier)) {
        return;
    }
    foreach (file($fichier, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $ligne) {
        $ligne = trim($ligne);
        if ($ligne === '' || str_starts_with($ligne, '#') || !str_contains($ligne, '=')) {
            continue;
        }
        [$cle, $valeur] = explode('=', $ligne, 2);
        $cle = trim($cle);
        $valeur = trim($valeur);
        // Guillemets facultatifs autour de la valeur
        if (strlen($valeur) >= 2 && ($valeur[0] === '"' || $valeur[0] === "'") && $valeur[-1] === $valeur[0]) {
            $valeur = substr($valeur, 1, -1);
        }
        if (getenv($cle) === false) {
            putenv("$cle=$valeur");
        }
    }
}

/** Valeur d'une variable d'environnement, ou valeur par défaut. */
function env(string $cle, string $defaut = ''): string
{
    $valeur = getenv($cle);
    return $valeur === false ? $defaut : $valeur;
}

charger_env(__DIR__ . '/../.env');
