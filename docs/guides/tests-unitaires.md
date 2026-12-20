# Guide : les tests unitaires avec PHPUnit

## Pourquoi ?

Un **test unitaire** est un petit programme qui vérifie automatiquement qu'une fonction donne le bon résultat.
Il est relancé à chaque pull request par le pipeline : si quelqu'un casse une fonction, le pipeline devient
**rouge** et la PR ne peut pas être fusionnée.

| Recette manuelle | Test unitaire |
|---|---|
| Une personne clique dans l'application | Un programme appelle une fonction |
| Vérifie un parcours complet | Vérifie une seule fonction |
| Lente, à refaire à la main | Instantanée, relancée à chaque PR |

On teste surtout les fonctions **sans base de données ni session** : validations, calculs, mises en forme.
C'est pour cela que le kit les range dans `includes/validation.php`.

## Lancer les tests

```bash
docker compose exec web vendor/bin/phpunit
```

| Symbole | Signification |
|---|---|
| `.` | Test réussi |
| `F` | Échec : la valeur obtenue n'est pas celle attendue |
| `E` | Erreur : le code a planté (fonction inconnue, erreur PHP) |
| `I` | Test incomplet (à écrire) : ne bloque pas le pipeline |

## Lire un test du kit (`tests/ValidationTest.php`)

```php
public function testNomCategorieVideEstRefuse(): void
{
    //               valeur ATTENDUE                 valeur OBTENUE
    $this->assertSame(['Le nom est obligatoire.'], valider_nom_categorie('   '));
}
```

## Écrire un test en 4 étapes

1. **Prévoir à la main** les cas et les résultats attendus, **avant** de coder le test :

| Appel | Résultat attendu | Pourquoi |
|---|---|---|
| `valider_salle('B12', '1', '30')` | `[]` | Tout est correct |
| `valider_salle('', '1', '30')` | 1 erreur | Nom vide |
| `valider_salle('B12', '9', '30')` | 1 erreur | Étage hors limites (cas limite : tester aussi 5 et 6) |
| `valider_salle('B12', '1', '0')` | 1 erreur | Capacité nulle |

2. **Écrire** une méthode par cas dans `tests/ValidationTest.php` (le nom commence par `test`) :

```php
public function testSalleValide(): void
{
    $this->assertSame([], valider_salle('B12', '1', '30'));
}

public function testSalleSansNomEstRefusee(): void
{
    $this->assertCount(1, valider_salle('', '1', '30'));
}
```

3. **Lancer** les tests, et faire **échouer exprès** un test une fois (changer la valeur attendue) pour vérifier
   qu'il détecte bien une erreur. Remettre la bonne valeur.
4. **Indiquer** dans la PR : « Tests unitaires : 2 tests ajoutés, tous verts ».

## Les assertions les plus utiles

| Assertion | Vérifie que... |
|---|---|
| `assertSame($attendu, $obtenu)` | les deux valeurs sont identiques (valeur **et** type) |
| `assertTrue($valeur)` / `assertFalse($valeur)` | la valeur est vraie / fausse |
| `assertCount($n, $tableau)` | le tableau contient `$n` éléments |
| `assertContains($element, $tableau)` | le tableau contient l'élément |
| `assertEqualsWithDelta($attendu, $obtenu, 0.01)` | deux nombres décimaux sont égaux à 0,01 près |

## Un nouveau fichier de fonctions à tester ?

Ajouter son `require_once` dans `tests/bootstrap.php`. Il ne doit pas se connecter à la base.

## Messages fréquents

| Message | Cause | Solution |
|---|---|---|
| `Call to undefined function valider_salle()` | Fichier non chargé ou nom mal écrit | Vérifier `tests/bootstrap.php` et l'orthographe |
| `No tests executed!` | Le fichier ne finit pas par `Test.php` ou les méthodes ne commencent pas par `test` | Renommer |
| `Failed asserting that two arrays are identical` | Le résultat diffère de l'attendu | Lire le détail `---Expected` / `+++Actual` : erreur dans le code **ou** dans la prévision |
