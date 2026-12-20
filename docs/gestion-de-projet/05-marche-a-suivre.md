# 5. La marche à suivre de notre projet

Une séance d'introduction (2 h), six séances de 4 h, puis la soutenance. Chaque séance de 4 h est un **sprint**
avec son **jalon** sur GitHub. L'énoncé de chaque séance détaille les missions ; cette page donne la vue d'ensemble.

## Le déroulé type d'une séance de 4 heures

| Moment | Durée | Quoi |
|---|---|---|
| Début | 5 min | **Daily** devant le tableau : où en est-on, qui est bloqué ? |
| | 15 min | **Sprint planning** : objectif de la séance, cartes déplacées de Backlog vers À faire, une personne par carte |
| Cœur | environ 3 h | Travail, PR, relectures. Point rapide à mi-séance (5 min) |
| Fin | 10 min | **Revue** : démonstration au client de ce qui est **fusionné** |
| | 10 min | **Rétrospective** et **compte rendu** (chef de projet, `docs/projet/comptes-rendus.md`) |

## Les étapes du projet

| Séance | Jalon | Tous | SLAM | SISR | Ce que le client valide |
|---|---|---|---|---|---|
| **Intro** (2 h) | -- | Découvrir le sujet, désigner le chef de projet, ébaucher la note de cadrage sur papier | | | Le chef de projet |
| **1** | J1 - Cadrage | Note de cadrage (01), cahier des charges (02), premiers risques et RGPD (06) | Découvrir le kit (connexion, CRUD) ; première PR : compléter le test unitaire à faire | Installer Docker sur **tous** les postes de l'équipe | Note de cadrage et cahier des charges |
| **2** | J2 - Conception | Estimer les user stories, préparer le cahier de recette (07) | User stories (03) et issues, maquettes (04), MCD (05) puis tables dans `bdd/init.sql` | Configurer le dépôt : protection, étiquettes, jalons, tableau et workflows | Backlog priorisé, maquettes, MCD |
| **3** | J3 - Sprint 1 | Développer et relire | Premières user stories « M » | Intégration continue obligatoire, PR rouge de démonstration | Premières fonctionnalités en local |
| **4** | J4 - Sprint 2 | Développer et relire | User stories suivantes | Hébergement InfinityFree, base de production, `.env`, déploiement continu | **Le site en ligne** |
| **5** | J5 - Sprint 3 | Commencer la recette | Dernières user stories, tests unitaires | Sauvegarde et restauration, recette de sécurité en ligne | Fonctionnalités « M » en ligne |
| **6** | J6 - Recette et livraison | Recette complète, corrections, README | Documentation utilisateur (08) | Fiche d'exploitation (09) | Procès-verbal de recette |
| **Soutenance** | -- | 10 min de présentation et de démonstration, 5 min de questions | | | |

## Le circuit de chaque tâche

```
Issue (une carte) → branche → commits → pull request (modèle rempli) → pipeline vert
→ relecture et approbation → fusion → issue fermée → déploiement automatique
```

Les **documents** suivent le même circuit que le code : une issue `DOC`, une branche `doc/...`, une PR, une relecture.

## Les rôles au quotidien

| Rôle | Responsabilités |
|---|---|
| **Client / Product Owner** (enseignant) | Répond aux questions sur le besoin, tranche les priorités, valide aux revues |
| **Chef de projet / Scrum Master** | Crée l'organisation, le dépôt et le compte d'hébergement ; anime daily, planning, revue et rétrospective ; tient le tableau à jour ; rédige les comptes rendus ; alerte l'enseignant en cas de blocage. **Il produit aussi** (code ou environnement). |
| **SLAM** | User stories, maquettes, MCD, développement, tests unitaires, documentation utilisateur |
| **SISR** | Postes et Docker, configuration du dépôt, pipeline, hébergement, base de production, sauvegarde, recette de sécurité, fiche d'exploitation |
| **Tout le monde** | Relire les PR des autres, rédiger les documents communs, faire la recette, préparer la soutenance |

## La soutenance (15 minutes)

| Partie | Durée | Contenu |
|---|---|---|
| Le projet | 2 min | Le client, le besoin, les utilisateurs |
| L'organisation | 2 min | Rôles, méthode, tableau, exemple de PR relue |
| **Démonstration en ligne** | 4 min | Un parcours par rôle, sur le site **en production** |
| Sécurité, RGPD, qualité | 2 min | Protections, tests, pipeline, recette |
| Bilan | (inclus) | Ce qui a marché, ce qu'on referait autrement |
| Questions | 5 min | Chaque membre doit pouvoir répondre sur **sa** partie |

Chaque membre prend la parole.
