# Guide : ajouter une table et ses pages (CRUD)

**CRUD** = *Create, Read, Update, Delete* : ajouter, lister, modifier, supprimer.
Le kit contient un exemple complet sur la table `categories`. Pour votre table, **recopiez-le et adaptez-le**
en suivant ces étapes. Exemple utilisé ici : une table `salles` (nom, étage, capacité).

## Étape 1 : créer la table (PR `feature/...-table-salles`)

Ajouter à la fin de `bdd/init.sql` :

```sql
CREATE TABLE IF NOT EXISTS salles (
    id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom       VARCHAR(50) NOT NULL UNIQUE,
    etage     TINYINT NOT NULL,
    capacite  SMALLINT UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO salles (nom, etage, capacite) VALUES ('B12', 1, 30), ('C05', 2, 18);
```

Puis recréer la base locale (**efface les données locales**) : `docker compose down -v` et `docker compose up -d`.
Prévenez l'équipe : chacun devra faire de même après la fusion.

Une **clé étrangère** se déclare ainsi (exemple d'une table `reservations`) :

```sql
    salle_id INT UNSIGNED NOT NULL,
    FOREIGN KEY (salle_id) REFERENCES salles(id) ON DELETE RESTRICT
```

## Étape 2 : les fonctions d'accès à la table

Copier `includes/categories.php` en `includes/salles.php`, puis remplacer `categorie` par `salle` et adapter
les colonnes. **Toutes les requêtes restent préparées** :

```php
function ajouter_salle(string $nom, int $etage, int $capacite): int
{
    $requete = db()->prepare('INSERT INTO salles (nom, etage, capacite) VALUES (:nom, :etage, :capacite)');
    $requete->execute(['nom' => $nom, 'etage' => $etage, 'capacite' => $capacite]);
    return (int) db()->lastInsertId();
}
```

Une liste avec jointure :

```php
function lister_reservations(): array
{
    return db()->query(
        'SELECT r.id, r.date_reservation, s.nom AS salle, u.nom AS utilisateur
         FROM reservations r
         JOIN salles s ON s.id = r.salle_id
         JOIN utilisateurs u ON u.id = r.utilisateur_id
         ORDER BY r.date_reservation'
    )->fetchAll();
}
```

## Étape 3 : la validation (et son test)

Dans `includes/validation.php`, ajouter une fonction **sans base de données**, qui retourne la liste des erreurs :

```php
function valider_salle(string $nom, string $etage, string $capacite): array
{
    $erreurs = [];
    if (nettoyer_texte($nom) === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }
    if (filter_var($etage, FILTER_VALIDATE_INT, ['options' => ['min_range' => -1, 'max_range' => 5]]) === false) {
        $erreurs[] = "L'étage doit être un nombre entre -1 et 5.";
    }
    if (filter_var($capacite, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
        $erreurs[] = 'La capacité doit être un nombre supérieur à 0.';
    }
    return $erreurs;
}
```

Puis écrire son test dans `tests/ValidationTest.php` : voir [tests-unitaires.md](tests-unitaires.md).

## Étape 4 : les pages

1. Copier `admin/categories.php` en `admin/salles.php` (liste + suppression).
2. Copier `admin/categorie.php` en `admin/salle.php` (formulaire ajout / modification).
3. Remplacer les noms de fonctions, les champs du formulaire et les colonnes du tableau.
4. Ajouter le lien dans le menu (`includes/header.php`), dans le bloc du bon rôle.

**Ne retirez jamais** ces lignes en adaptant :

| Ligne | Rôle |
|---|---|
| `require_once .../includes/securite.php` | Session, CSRF, `e()`, contrôle d'accès |
| `exiger_role('admin');` | Seul le bon rôle ouvre la page |
| `verifier_csrf();` au début de chaque traitement POST | Protection CSRF |
| `<?= champ_csrf() ?>` dans chaque `<form method="post">` | Protection CSRF |
| `<?= e(...) ?>` pour chaque donnée affichée | Protection XSS |
| `(int)` sur les identifiants | Un identifiant est toujours un entier |
| `rediriger(...)` après un enregistrement réussi | Évite le double envoi en rechargeant la page |

## Étape 5 : tester, puis PR

Tester les 4 opérations, les messages d'erreur, et l'accès avec le mauvais rôle. Reporter ces tests dans le
tableau de recette de la PR.

## Pour aller plus loin

- **Liste déroulante** remplie depuis la base (choisir la salle d'une réservation) :

```php
<select name="salle_id" class="form-select" required>
    <?php foreach (lister_salles() as $salle): ?>
        <option value="<?= (int) $salle['id'] ?>" <?= (int) $salle['id'] === (int) $reservation['salle_id'] ? 'selected' : '' ?>>
            <?= e($salle['nom']) ?>
        </option>
    <?php endforeach; ?>
</select>
```

- **L'utilisateur connecté** : `utilisateur()['id']` donne son identifiant, par exemple pour enregistrer l'auteur
  d'une réservation. Ne jamais le prendre dans un champ caché du formulaire (modifiable par l'utilisateur).
- **Un utilisateur ne voit que ses données** : ajouter `WHERE utilisateur_id = :id` avec `utilisateur()['id']`,
  aussi pour la modification et la suppression (sinon il peut changer l'`id` dans l'adresse).
