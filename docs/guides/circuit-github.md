# Guide : le circuit de travail avec GitHub

**Règle d'or :** `main` est protégée. Tout passe par une **issue**, une **branche** et une **pull request** (PR).

## Le circuit en 8 étapes

| # | Étape | Où | Commande ou action |
|---|---|---|---|
| 1 | Prendre une issue du tableau, se l'assigner, la passer en **En cours** | GitHub | *Assignees* → soi-même |
| 2 | Partir d'un `main` à jour | Terminal | `git switch main` puis `git pull` |
| 3 | Créer sa branche | Terminal | `git switch -c feature/12-ajouter-salle` |
| 4 | Coder **et tester en local** | VS Code, navigateur | http://localhost:8080 , `docker compose exec web vendor/bin/phpunit` |
| 5 | Enregistrer par petites étapes | Terminal | `git add .` puis `git commit -m "Ajoute le formulaire de salle"` |
| 6 | Publier la branche | Terminal | `git push -u origin feature/12-ajouter-salle` |
| 7 | Ouvrir la PR, remplir le modèle, `Closes #12`, demander un relecteur, passer la carte en **En relecture** | GitHub | *Compare & pull request* |
| 8 | Le relecteur teste la branche, commente ou approuve, puis **fusionne** | GitHub + terminal | voir ci-dessous |

## Le relecteur teste la branche en local

```bash
git fetch
git switch feature/12-ajouter-salle
# tester dans le navigateur, lancer les tests
docker compose exec web vendor/bin/phpunit
git switch main
```

Il approuve (*Review changes* → *Approve*) seulement si : le pipeline est vert, la recette décrite est crédible,
les règles de sécurité sont respectées. Après la fusion : *Delete branch*.

## Après une fusion : tout le monde se met à jour

```bash
git switch main
git pull
```

## Ma branche est en retard sur `main` (ou GitHub signale un conflit)

```bash
git switch main && git pull
git switch feature/12-ajouter-salle
git merge main
# en cas de conflit : ouvrir les fichiers signalés dans VS Code, choisir le bon code,
# supprimer les marqueurs <<<<<<< ======= >>>>>>>, puis :
git add .
git commit -m "Fusionne main dans feature/12-ajouter-salle"
git push
```

## Noms et messages

| Élément | Convention | Exemple |
|---|---|---|
| Branche | `type/numero-description` | `feature/12-ajouter-salle`, `doc/3-cahier-des-charges`, `env/8-pipeline-ci`, `fix/21-date-vide` |
| Commit | Verbe au présent, ce que fait le commit | `Ajoute la vérification du créneau libre` |
| PR | Même titre que l'issue | `US3 : réserver une salle` |

## Ce qu'il ne faut pas faire

- Travailler directement sur `main` (le push sera refusé).
- Fusionner sa propre PR sans relecture.
- Faire une PR géante qui mélange trois fonctionnalités.
- Ajouter `.env`, `vendor/` ou une sauvegarde `.sql` de production au dépôt.

## Les étiquettes et jalons du projet (séance 2, SISR)

| Étiquette | Usage |
|---|---|
| `type:fonctionnalite` | User story (code) |
| `type:document` | Document du dossier `docs/projet` |
| `type:environnement` | Docker, dépôt, pipeline, hébergement |
| `type:anomalie` | Défaut trouvé en recette |
| `priorite:haute`, `priorite:moyenne`, `priorite:basse` | Ordre de réalisation |
| `bloquant` | Empêche quelqu'un d'avancer |

Les modèles d'issue appliquent automatiquement l'étiquette `type:...` **si elle existe** : créez-les avant les issues.

Jalons (*Issues > Milestones*) : `J1 - Cadrage`, `J2 - Conception`, `J3 - Sprint 1`, `J4 - Sprint 2`,
`J5 - Sprint 3`, `J6 - Recette et livraison`, avec la date de chaque séance.

Tableau (*Projects*, modèle **Board**) : colonnes **Backlog**, **À faire**, **En cours**, **En relecture**,
**Terminé** ; une seule carte « En cours » par personne. Workflows à activer : *Auto-add to project*
(issues du dépôt), *Item closed* et *Pull request merged* → **Terminé**.
