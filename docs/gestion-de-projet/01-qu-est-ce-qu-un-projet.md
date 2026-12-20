# 1. Qu'est-ce qu'un projet ?

## Définition

Un **projet** est un travail **unique**, avec un **objectif** précis, un **début** et une **fin**, mené par une
**équipe** avec des **moyens limités**. Développer votre application en 6 séances est un projet ; faire tourner
la cafétéria chaque jour n'en est pas un (c'est une activité courante).

## Le triangle de fer : coût, délai, périmètre

Tout projet doit équilibrer trois contraintes :

| Contrainte | Question | Dans notre projet |
|---|---|---|
| **Coût** | Avec quels moyens ? | 5 ou 6 personnes, des outils gratuits |
| **Délai** | Pour quand ? | 6 séances de 4 heures, puis la soutenance |
| **Périmètre / qualité** | Pour faire quoi, et avec quel niveau d'exigence ? | Les fonctionnalités du cahier des charges, sécurisées et testées |

Si l'une change, les autres bougent. Ajouter une fonctionnalité sans ajouter de temps ni de personnes, c'est
prendre le risque de baisser la qualité ou de rater l'échéance.

- En **cascade**, le périmètre est fixé au départ, puis on calcule le coût et le délai.
- En **agile**, le coût et le délai sont fixes (des sprints de durée fixe, une équipe stable) : c'est le
  **périmètre qui s'adapte**. On livre d'abord ce qui a le plus de valeur. **C'est notre cas** : le délai est
  imposé, on priorise les fonctionnalités (« M » d'abord).

## Qui fait quoi ? MOA et MOE

| Rôle | Signification | Rôle dans le projet | Chez nous |
|---|---|---|---|
| **MOA** : maîtrise d'ouvrage | Celui qui **commande** et utilisera le produit | Exprime le besoin, fixe les priorités, valide | L'enseignant, qui joue le client et le Product Owner |
| **MOE** : maîtrise d'œuvre | Celui qui **réalise** | Conçoit, développe, teste, livre | Votre équipe |

Les **parties prenantes** sont toutes les personnes concernées par le projet : client, utilisateurs, équipe,
mais aussi l'hébergeur ou la personne dont les données sont enregistrées (RGPD).

## Pourquoi les projets échouent

Les causes les plus fréquentes, et ce qui les évite dans notre projet :

| Cause | Ce qui l'évite |
|---|---|
| Le besoin est flou ou mal compris | Note de cadrage et cahier des charges validés par le client |
| Le périmètre gonfle sans fin (*scope creep*, dérive du périmètre) | Priorités MoSCoW, backlog, le client tranche |
| On découvre les problèmes à la fin | Sprints courts, démonstration à chaque fin de séance, tests |
| Personne ne sait qui fait quoi | Tableau Kanban, une issue assignée à une personne |
| Le code d'un membre casse celui des autres | Branches, pull requests, relecture, pipeline |
| La sécurité est pensée trop tard | Analyse des risques dès la séance 1, protections du kit |

## Projet ou méthode ?

Une **méthode de gestion de projet** dit **quoi faire, quand, comment et pourquoi**. Attention à deux confusions :

- **PMBOK** (guide du Project Management Institute) : un recueil de **bonnes pratiques**, pas une méthode.
- **DevOps** : une **démarche** qui rapproche le développement (*dev*) et l'exploitation (*ops*), pas une
  méthode de gestion de projet. Votre pipeline CI/CD en est une application : les SLAM et les SISR travaillent
  ensemble pour livrer automatiquement.

---
**À retenir :** un projet a un objectif, un délai, des moyens limités. On équilibre coût, délai et périmètre.
Le client (MOA) dit **quoi**, l'équipe (MOE) décide **comment**.
