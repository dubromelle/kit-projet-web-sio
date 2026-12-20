# 3. Scrum en pratique

> Le Guide Scrum, écrit par Ken Schwaber et Jeff Sutherland, est gratuit sur https://scrumguides.org
> (dernière version : novembre 2020). Scrum y est défini comme un **cadre léger** qui aide des équipes à
> apporter de la valeur grâce à des solutions adaptatives pour des problèmes complexes.

Scrum tient en **3 rôles**, **5 événements** et **3 artefacts**.

## Itératif et incrémental

- **Itératif :** on répète le même cycle (le sprint).
- **Incrémental :** à chaque cycle, on **ajoute** une partie qui fonctionne au produit (un incrément).

On expérimente, on montre, on recueille l'avis du client, on améliore, et on recommence.

## Les 3 piliers et les 5 valeurs

**Piliers :** **transparence** (tout le monde voit l'état réel du travail : le tableau Kanban), **inspection**
(on vérifie souvent le produit et la façon de travailler : revue et rétrospective), **adaptation** (on corrige
dès qu'un écart apparaît).

**Valeurs :** **engagement** (on s'engage sur l'objectif du sprint), **courage** (dire qu'on est bloqué, refuser
une PR qui ne va pas), **concentration** (une tâche à la fois), **ouverture** (partager les difficultés),
**respect** (des coéquipiers et de leur travail).

## Les 3 rôles

| Rôle | Responsabilité | Chez nous |
|---|---|---|
| **Product Owner** (PO) | La voix du client : gère et **priorise le backlog**, accepte ou refuse le travail livré | L'enseignant |
| **Scrum Master** | Garant de la méthode : anime les réunions, **lève les obstacles**, protège l'équipe | Le chef de projet (il développe ou administre aussi) |
| **Developers** (l'équipe de réalisation) | **Réalisent** l'incrément : conception, code, tests, documentation, déploiement | Tous les SLAM et SISR, chef de projet compris |

L'équipe est **auto-organisée** (elle décide comment répartir le travail), **pluridisciplinaire** (toutes les
compétences sont dans l'équipe : développement, base de données, réseau, hébergement) et de **petite taille**
(10 personnes au plus selon le guide de 2020 ; vous êtes 5 ou 6).

## Les 5 événements, adaptés à nos séances de 4 heures

Le **sprint** dure normalement de 1 à 4 semaines. Dans notre semaine en immersion, **un sprint = une séance**.

| Événement | But | Durée chez nous | Qui |
|---|---|---|---|
| **Sprint** | Le cycle de travail lui-même, de durée fixe | Une séance de 4 h | Toute l'équipe |
| **Sprint planning** | Choisir l'**objectif** du sprint et les user stories du backlog qui seront faites | 15 min en début de séance | Équipe + PO |
| **Daily scrum** (mêlée quotidienne) | Se synchroniser et repérer les blocages | 5 min en début de séance, et un point rapide à mi-séance | Équipe (debout, devant le tableau) |
| **Sprint review** (revue) | **Montrer** ce qui fonctionne au client et recueillir son avis | 10 min en fin de séance | Équipe + PO |
| **Sprint retrospective** | Améliorer la **façon de travailler** (pas le produit) | 10 min, après la revue | Équipe |

Pour le daily, trois questions aident (elles ne sont plus obligatoires dans le guide de 2020) :
qu'ai-je fait pour l'objectif du sprint ? que vais-je faire ? qu'est-ce qui me bloque ?

Pour la rétrospective, une méthode simple : chacun écrit **ce qui a marché**, **ce qui n'a pas marché**,
**ce qu'on change**. L'équipe retient **une** action pour le sprint suivant, notée dans le compte rendu.

## Les 3 artefacts

| Artefact | Contenu | Chez nous |
|---|---|---|
| **Product backlog** | La liste **priorisée** de tout ce qu'il faudrait faire, tenue par le PO | Le document 03 (user stories) et la colonne **Backlog** du tableau |
| **Sprint backlog** | Les éléments choisis pour le sprint en cours, et le plan pour les réaliser | Les cartes du jalon de la séance, colonne **À faire** |
| **Incrément** | Le produit utilisable obtenu à la fin du sprint | La branche `main`, en ligne grâce au pipeline |

## La définition de « terminé » (*Definition of Done*)

Une user story n'est **terminée** que si **tout** ceci est vrai :

- [ ] tous ses critères d'acceptation sont vérifiés en local ;
- [ ] les règles de sécurité sont respectées (requêtes préparées, `e()`, CSRF, `exiger_role()`) ;
- [ ] les tests unitaires passent, et un test est ajouté si une fonction de validation a été écrite ;
- [ ] la pull request est relue, approuvée et **fusionnée**, le pipeline est vert ;
- [ ] la fonctionnalité marche **en ligne** (à partir de la séance 4) ;
- [ ] la documentation utilisateur est à jour si l'écran a changé.

« J'ai fini, il reste juste à tester » : **ce n'est pas terminé**.

## Suivre l'avancement : le *burndown chart*

Un graphique qui montre, jour après jour (chez nous : heure après heure), le **travail restant** du sprint (en
points). La courbe doit descendre vers zéro à la fin du sprint. Une courbe plate signale un blocage.

---
**À retenir :** un sprint = une séance. Planning au début, daily rapide, revue et rétrospective à la fin.
Terminé = fusionné, testé, sécurisé, et en ligne.
