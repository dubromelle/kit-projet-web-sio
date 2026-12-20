<?php
/**
 * EXEMPLE : accès à la table categories (à recopier pour vos tables).
 *
 * Toutes les requêtes sont PRÉPARÉES : les valeurs saisies ne sont jamais
 * collées dans le texte SQL (protection contre l'injection SQL).
 */
require_once __DIR__ . '/db.php';

function lister_categories(): array
{
    return db()->query('SELECT id, nom, description FROM categories ORDER BY nom')->fetchAll();
}

function trouver_categorie(int $id): ?array
{
    $requete = db()->prepare('SELECT id, nom, description FROM categories WHERE id = :id');
    $requete->execute(['id' => $id]);
    return $requete->fetch() ?: null;
}

function nom_categorie_existe(string $nom, ?int $saufId = null): bool
{
    $requete = db()->prepare('SELECT COUNT(*) FROM categories WHERE nom = :nom AND id <> :id');
    $requete->execute(['nom' => $nom, 'id' => $saufId ?? 0]);
    return (int) $requete->fetchColumn() > 0;
}

function ajouter_categorie(string $nom, ?string $description): int
{
    $requete = db()->prepare('INSERT INTO categories (nom, description) VALUES (:nom, :description)');
    $requete->execute(['nom' => $nom, 'description' => $description]);
    return (int) db()->lastInsertId();
}

function modifier_categorie(int $id, string $nom, ?string $description): void
{
    $requete = db()->prepare('UPDATE categories SET nom = :nom, description = :description WHERE id = :id');
    $requete->execute(['id' => $id, 'nom' => $nom, 'description' => $description]);
}

function supprimer_categorie(int $id): void
{
    $requete = db()->prepare('DELETE FROM categories WHERE id = :id');
    $requete->execute(['id' => $id]);
}
