# 4. Kanban et les outils

## Kanban

Kanban vient de l'industrie (Taiichi Ohno, chez Toyota) et a été adapté au développement logiciel par
David J. Anderson (2010). Son objectif : **faire circuler le travail** sans embouteillage.

Quatre principes :

1. **Visualiser le travail** : un tableau avec une colonne par étape, une carte par tâche.
2. **Limiter le travail en cours** (*WIP*, *Work In Progress*) : un nombre maximum de cartes par colonne.
3. **Gérer le flux** : repérer où les cartes s'accumulent (le **goulot d'étranglement**) et le résoudre.
4. **S'améliorer en continu** (*kaizen*).

Exemple : si la colonne « En relecture » contient 4 cartes, il est inutile de commencer un nouveau
développement : mieux vaut **relire** les PR en attente. Les développeurs préfèrent souvent coder que relire ou
tester ; la limite les y oblige.

## Scrum ou Kanban ?

| Critère | Scrum | Kanban |
|---|---|---|
| Rythme | Sprints de durée fixe | Flux continu |
| Rôles | PO, Scrum Master, développeurs | Aucun rôle obligatoire |
| Planification | Au début de chaque sprint | Au fil de l'eau |
| Changement | Évité pendant le sprint (sauf urgence) | Possible à tout moment |
| Engagement | Sur l'objectif du sprint | Facultatif |
| Indicateurs | Vélocité (points réalisés par sprint), burndown | Temps de cycle (durée d'une carte de « En cours » à « Terminé »), débit |
| Pour | Développer un produit nouveau | Support, maintenance, demandes variées |

**Notre choix : Scrumban.** Des sprints (une séance) et des rôles Scrum, avec un tableau Kanban qui limite
le travail en cours.

## Notre tableau GitHub Projects

| Backlog | À faire | En cours | En relecture | Terminé |
|---|---|---|---|---|
| Toutes les issues créées, rangées par priorité | Les issues du sprint (jalon de la séance) | **1 carte par personne au plus** | PR ouverte, en attente de relecture | PR fusionnée, issue fermée automatiquement |

- Une carte = une **issue** (user story, document, tâche d'environnement ou anomalie).
- Chaque carte a **une seule personne** assignée, une étiquette `type:...` et un **jalon**.
- Le passage en **Terminé** est automatique : la PR contient `Closes #12`, sa fusion ferme l'issue.

Configuration détaillée : [docs/guides/circuit-github.md](../guides/circuit-github.md).

> **Dépôt public :** avec l'offre gratuite de GitHub, le dépôt et le tableau sont **publics**. Tout ce qui est
> écrit dans une issue, une carte ou un commentaire est lisible par tous : jamais de mot de passe, jamais de
> donnée personnelle réelle.

## Les autres outils du marché

Vous les rencontrerez en stage et en entreprise :

| Outil | Éditeur | Points forts | Limites |
|---|---|---|---|
| **GitHub Projects** | GitHub (Microsoft) | Intégré au code : issues, PR, pipeline et tableau au même endroit | Moins riche pour la planification pure |
| **Trello** | Atlassian | Très simple, tableau Kanban en quelques minutes, idéal pour débuter ou hors développement | Peu adapté au suivi du code ; fonctions avancées payantes |
| **Jira** | Atlassian | La référence en entreprise : Scrum et Kanban complets, sprints, burndown, rapports, workflows personnalisés | Complexe à configurer ; gratuit seulement pour de petites équipes |
| **GitLab** (issues et boards) | GitLab | Comme GitHub, peut être hébergé dans l'entreprise | -- |
| **Azure DevOps Boards** | Microsoft | Très utilisé avec .NET et Visual Studio | -- |
| Planner, Notion, ClickUp... | Divers | Gestion de tâches généraliste | Pas pensés pour le code |

Pour choisir un outil, une entreprise construit une **grille de critères pondérés** : méthode gérée (agile ou
non), lien avec le code, prix, hébergement des données (RGPD), facilité de prise en main.

---
**À retenir :** Kanban = visualiser, limiter le travail en cours, faire circuler. Sur notre tableau : une carte
« En cours » par personne, et on relit les PR avant de commencer autre chose.
