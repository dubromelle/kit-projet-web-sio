# 7. Les user stories et l'estimation

## La forme

> **En tant que** [rôle], **je veux** [action] **afin de** [bénéfice].

Exemple (sujet « Ludothèque ») : *En tant qu'**élève**, je veux **filtrer les jeux par nombre de joueurs**
afin de **trouver un jeu pour mon groupe**.*

Le « afin de » est important : il explique la **valeur**, et aide le client à prioriser.

## Les critères d'acceptation

Ils disent **quand la story est réussie**. Ils deviennent les cas du cahier de recette. Forme conseillée :

> **Étant donné** [situation], **quand** [action], **alors** [résultat observable].

- Étant donné un élève connecté, quand il choisit « 4 joueurs », alors seuls les jeux jouables à 4 s'affichent.
- Étant donné un filtre sans résultat, quand la liste est vide, alors le message « Aucun jeu ne correspond. » s'affiche.
- Étant donné un visiteur non connecté, quand il ouvre la page, alors il est redirigé vers la connexion.

## Une bonne user story est INVEST

| Lettre | Critère | Question à se poser |
|---|---|---|
| **I** | Indépendante | Peut-on la réaliser sans attendre une autre ? |
| **N** | Négociable | Le client peut-il en discuter les détails ? |
| **V** | De valeur | Apporte-t-elle quelque chose à un utilisateur ? |
| **E** | Estimable | L'équipe sait-elle évaluer l'effort ? |
| **S** | Petite (*Small*) | Tient-elle dans une séance ? |
| **T** | Testable | A-t-elle des critères d'acceptation vérifiables ? |

## Découper une story trop grosse

« En tant qu'admin, je veux **gérer les jeux** » est trop gros. On découpe par opération :

| Story | Points |
|---|---|
| ... je veux **voir la liste** des jeux | 2 |
| ... je veux **ajouter** un jeu (avec contrôles de saisie) | 3 |
| ... je veux **modifier** un jeu | 2 |
| ... je veux **retirer** un jeu qui n'est plus prêté | 2 |

Le CRUD du kit (`admin/categories.php`) couvre ces 4 stories pour la table `categories` : c'est votre modèle.

## Prioriser : MoSCoW

| Priorité | Signification | Règle |
|---|---|---|
| **M** (*Must*) | Indispensable | Sans elle, le produit n'a pas de sens. Visez 5 à 7 stories « M » |
| **S** (*Should*) | Importante | À faire si possible |
| **C** (*Could*) | Bonus | Si on a le temps |
| **W** (*Won't*) | Pas cette fois | Notée pour plus tard, hors du projet |

Le **client tranche** les priorités, pas l'équipe.

## Estimer : les points et le planning poker

On estime l'**effort** relatif (difficulté, quantité de travail, incertitude) en **points**, avec la suite
1, 2, 3, 5, 8, 13. Pas en heures : on compare les stories entre elles.

**Planning poker :**

1. Le chef de projet lit la story ; l'équipe pose ses questions (au client si besoin).
2. Chacun choisit sa carte **en secret** (ou ses doigts), puis tout le monde montre en même temps.
3. Si les estimations sont proches : on prend la plus fréquente.
4. Sinon, **le plus bas et le plus haut expliquent** leur choix ; on revote.
5. Une story à 13 ou plus est **découpée**.

Repères pour notre projet : afficher une liste = 2 ; formulaire avec contrôles = 3 ; formulaire avec
une règle de gestion (créneau libre, places restantes) = 5.

## La vélocité

La **vélocité** est le nombre de points **terminés** (selon la définition de « terminé ») pendant un sprint.
Après le sprint 1, elle aide à choisir ce que l'équipe peut réellement faire au sprint suivant.
