# 07 · Cahier de recette

> **À quoi sert ce document ?** La recette vérifie que l'application fait **ce que dit le cahier des charges**.
> On écrit les cas de test **avant** de tester (séance 2), en prévoyant le résultat attendu, puis on les exécute
> (séances 5 et 6) et on note le résultat obtenu. Toute différence devient une issue « Anomalie ».
>
> Chaque critère d'acceptation d'une user story donne au moins un cas de test.

## 1. Conditions de la recette

| Élément | Valeur |
|---|---|
| Version testée | <!-- ex. commit abc1234 du 12/05 --> |
| Environnement | ☐ local (Docker) ☐ production (InfinityFree) |
| Navigateur | |
| Testeur | |
| Date | |

## 2. Jeu d'essai (données préparées)

> Les données à saisir avant les tests, inventées. Ex. 3 salles, 2 utilisateurs, 1 réservation existante.

## 3. Cas de test

| N° | User story | Étapes | Résultat attendu | Résultat obtenu | OK / KO | Anomalie |
|---|---|---|---|---|---|---|
| T0 | US0 | Admin connecté, ajouter la catégorie « Audio » | « Catégorie ajoutée. », « Audio » dans la liste | | | |
| T0b | US0 | Ajouter une catégorie sans nom | « Le nom est obligatoire. », rien n'est enregistré | | | |
| T1 | | | | | | |

## 4. Recette de sécurité

| N° | Test | Résultat attendu | Obtenu | OK / KO |
|---|---|---|---|---|
| S1 | Ouvrir `/admin/` sans être connecté | Redirection vers la connexion | | |
| S2 | Ouvrir `/admin/` avec `user.demo` | Refus (403) | | |
| S3 | Saisir `<script>alert(1)</script>` dans un champ texte | Le texte s'affiche tel quel, aucune fenêtre | | |
| S4 | Saisir `' OR 1=1 --` comme identifiant | « Identifiant ou mot de passe incorrect. » | | |
| S5 | En ligne : ouvrir `https://.../.env` | Refus (403) | | |
| S6 | En ligne : ouvrir `https://.../bdd/init.sql` | Refus (403 ou 404) | | |
| S7 | En ligne : se connecter avec `admin.demo` / `Admin-Demo-2026` | Refusé (mot de passe remplacé) | | |

## 5. Bilan

| Total | OK | KO | Anomalies ouvertes | Décision du client |
|---|---|---|---|---|
| | | | | ☐ acceptée ☐ acceptée avec réserves ☐ refusée |

---
**Check-list avant la PR :** ☐ chaque user story « M » a au moins un cas ☐ chaque résultat attendu est précis ☐ chaque KO a son issue
