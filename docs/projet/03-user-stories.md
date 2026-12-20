# 03 · User stories (backlog du produit)

> **À quoi sert ce document ?** Il découpe chaque fonctionnalité du cahier des charges en **user stories** : de petits
> besoins vus par l'utilisateur, réalisables en moins d'une séance. Chaque user story devient ensuite une **issue
> GitHub** (modèle « Fonctionnalité ») et une carte du tableau Kanban.
>
> Forme : **En tant que** [rôle], **je veux** [action] **afin de** [bénéfice].
> Une bonne user story est **INVEST** : Indépendante, Négociable, de Valeur, Estimable, Petite (Small), Testable.

## Estimation

> On estime l'effort en **points** (1, 2, 3, 5, 8), en comparant les user stories entre elles, pas en heures.
> Repère : « afficher une liste » = 2 ; « formulaire d'ajout avec contrôles » = 3 ; plus de 8 = à découper.

## Exemple complet (fourni par le kit)

| N° | User story | Critères d'acceptation | Points | Priorité | Sprint |
|---|---|---|---|---|---|
| US0 | En tant qu'**admin**, je veux **ajouter une catégorie** afin de **classer le matériel**. | 1. Le nom est obligatoire (2 à 50 caractères). 2. Deux catégories ne peuvent pas avoir le même nom. 3. Après l'ajout, la catégorie apparaît dans la liste avec un message de confirmation. 4. Un utilisateur non admin reçoit un refus (403). | 3 | M | fourni |

## Le backlog de l'équipe

| N° | User story | Critères d'acceptation | Points | Priorité | Sprint | Issue |
|---|---|---|---|---|---|---|
| US1 | En tant que ..., je veux ... afin de ... | 1. ... 2. ... | | M | 1 | #  |
| US2 | | | | | | |
| US3 | | | | | | |

> Rangez les lignes par priorité : le haut du tableau est réalisé en premier.

---
**Check-list avant la PR :** ☐ chaque fonctionnalité « M » du cahier des charges a au moins une user story ☐ chaque user story a des critères d'acceptation vérifiables ☐ aucune n'est estimée à plus de 8 ☐ les issues sont créées et le numéro est reporté
