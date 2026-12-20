# Guide : la sécurité dans le projet

Le kit fournit toutes les protections. Votre travail : **les utiliser dans chaque page**, et le vérifier en relecture.
Chaque règle : le risque, ce qu'il faut écrire, ce qu'il ne faut pas écrire.

## 1. Injection SQL → requêtes préparées

**Risque :** l'utilisateur saisit du SQL qui est exécuté par la base (`' OR 1=1 --` pour se connecter sans mot de passe).

```php
// ✅ OUI : la valeur est envoyée séparément du SQL
$requete = db()->prepare('SELECT * FROM salles WHERE nom = :nom');
$requete->execute(['nom' => $_POST['nom']]);

// ❌ NON : la saisie est collée dans le SQL
db()->query("SELECT * FROM salles WHERE nom = '" . $_POST['nom'] . "'");
```

## 2. XSS (injection de script) → `e()` à chaque affichage

**Risque :** une donnée contient `<script>...</script>`. Affichée telle quelle, le script s'exécute chez tous les
visiteurs (vol de session, fausse page de connexion...).

```php
<!-- ✅ OUI -->
<td><?= e($salle['nom']) ?></td>
<input name="nom" value="<?= e($salle['nom']) ?>">

<!-- ❌ NON -->
<td><?= $salle['nom'] ?></td>
```

`e()` transforme `<` en `&lt;` : le navigateur affiche le texte au lieu de l'exécuter.
Exception : un **entier** forcé avec `(int)` peut s'afficher sans `e()`.

## 3. CSRF (requête forcée) → jeton dans chaque formulaire POST

**Risque :** un site piégé fait envoyer, par le navigateur d'un admin connecté, un formulaire « supprimer » vers
votre application. Le jeton secret, que le site piégé ne connaît pas, bloque la requête.

```php
// Dans le formulaire
<form method="post">
    <?= champ_csrf() ?>
    ...
</form>

// Au début du traitement
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_csrf();
    ...
}
```

Toute action qui **modifie** des données se fait en **POST** (jamais par un lien `<a href="supprimer.php?id=3">`).

## 4. Contrôle d'accès → `exiger_role()` en haut de chaque page réservée

**Risque :** cacher un lien du menu ne protège rien : on peut taper l'adresse de la page.

```php
require_once __DIR__ . '/../includes/securite.php';
exiger_role('admin');          // ou exiger_role('utilisateur'), ou exiger_connexion()
```

Et quand un utilisateur ne doit voir que **ses** données, on filtre aussi en SQL :
`WHERE id = :id AND utilisateur_id = :moi` avec `'moi' => utilisateur()['id']`.

## 5. Mots de passe → `password_hash()` et `password_verify()`

```php
// Créer un compte
$hash = password_hash($motDePasse, PASSWORD_DEFAULT);   // on enregistre $hash, jamais $motDePasse

// Vérifier à la connexion (déjà fait dans connexion.php)
password_verify($saisi, $hashEnBase);
```

`est_mot_de_passe_robuste()` (dans `validation.php`) vérifie les recommandations de la CNIL.
Les mots de passe de démonstration sont publics : ils sont **remplacés en production**
(`outils/hacher-mot-de-passe.php`).

## 6. Session sécurisée (déjà en place dans `securite.php`)

| Réglage | Protection |
|---|---|
| Cookie `httponly` | Le JavaScript ne peut pas lire le cookie de session |
| Cookie `secure` en HTTPS | Le cookie ne circule pas en clair |
| `samesite=Lax` | Le cookie n'est pas envoyé par les formulaires d'autres sites |
| `session_regenerate_id()` à la connexion | Empêche la fixation de session |
| Déconnexion après 30 min d'inactivité | Limite l'usage d'un poste resté ouvert |
| Même message d'erreur pour identifiant ou mot de passe faux | Ne révèle pas quels identifiants existent |

## 7. Secrets → `.env` hors du dépôt

Le dépôt est **public** : tout ce qui y entre est lisible par tout le monde, **même après suppression** (historique Git).

| Secret | Où il va |
|---|---|
| Mot de passe de la base de production | Fichier `.env` sur le serveur uniquement |
| Identifiants FTP | Secrets GitHub (`Settings > Secrets and variables > Actions`) |
| Mot de passe du compte InfinityFree | Gestionnaire de mots de passe du chef de projet |

En cas de secret poussé par erreur : **changer immédiatement le mot de passe**, puis prévenir l'enseignant.
Supprimer le fichier ne suffit pas.

## 8. Fichiers protégés par `.htaccess`

`.env`, `*.sql`, `*.md`, `composer.json`, `phpunit.xml` → **403** ; dossiers `bdd/`, `includes/`, `tests/`,
`vendor/`, `docs/`, `outils/`, `.git/` → **404**. À vérifier en ligne pendant la recette de sécurité.

## Check-list du relecteur

- [ ] Aucune requête SQL construite avec `.` et une variable
- [ ] Chaque `<?= ... ?>` affichant du texte utilise `e()`
- [ ] Chaque formulaire POST a `champ_csrf()`, chaque traitement POST `verifier_csrf()`
- [ ] Chaque page réservée commence par `exiger_role()` ou `exiger_connexion()`
- [ ] Aucun mot de passe, aucune donnée réelle dans le code ni dans `bdd/init.sql`
