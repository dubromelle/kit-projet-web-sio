## Ce que fait cette pull request

<!-- En une ou deux phrases : quelle fonctionnalité, quel document ou quelle correction ? -->

Closes #<!-- numéro de l'issue : elle se fermera toute seule à la fusion -->

## Type

- [ ] Fonctionnalité (code)
- [ ] Document projet
- [ ] Environnement, hébergement ou pipeline
- [ ] Correction d'anomalie

## Recette de ma modification (tests faits en local avant de demander la relecture)

| Cas testé | Résultat attendu | Résultat obtenu | OK ? |
|---|---|---|---|
| <!-- ex. ajout d'une salle valide --> | <!-- la salle apparaît dans la liste --> | | |
| <!-- ex. ajout sans nom --> | <!-- message « Le nom est obligatoire. » --> | | |
| Non-régression : les pages déjà existantes fonctionnent toujours | Aucune erreur | | |

## Sécurité (cocher ce qui est vérifié)

- [ ] Requêtes SQL **préparées** uniquement
- [ ] Données affichées avec `e()`
- [ ] Formulaires POST avec `champ_csrf()` et `verifier_csrf()`
- [ ] Page protégée par `exiger_role()` si elle est réservée
- [ ] Aucun mot de passe, aucune donnée personnelle réelle dans le dépôt
- [ ] Sans objet (document)

## Tests unitaires

- [ ] `docker compose exec web vendor/bin/phpunit` passe en local
- [ ] J'ai ajouté un test pour ma nouvelle fonction de validation (si j'en ai écrit une)

## IA

<!-- Obligatoire. Outil utilisé, pour quoi faire, ce que j'ai vérifié ou corrigé.
     Ou : « Pas d'IA utilisée ».
     Rappel : jamais de mot de passe ni de donnée personnelle dans une IA. -->

## Captures d'écran (facultatif)
