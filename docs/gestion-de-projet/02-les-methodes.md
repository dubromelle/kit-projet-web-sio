# 2. Les méthodes de gestion de projet

Deux grandes familles : les méthodes **classiques** (on planifie tout, puis on exécute) et les méthodes
**agiles** (on avance par petits cycles et on s'adapte).

## Une image pour comprendre : le voyage

| | Cascade (plan fixe) | Agile (itérations) |
|---|---|---|
| Préparation | Tout l'itinéraire jour par jour : Paris jour 1 et 2, Lyon jour 3 et 4, Marseille jour 5 et 6. Tout est réservé. | Les grandes étapes : Paris, Lyon, Marseille, avec quelques idées pour chaque ville. |
| Pendant le voyage | On suit le programme, sans changement. | On découvre un festival à Paris : on reste un jour de plus. On adapte chaque étape. |
| Risque | Le programme ne correspond plus aux envies, mais il est trop tard. | Ne pas tout voir, si on ne fixe pas de priorités. |

## Les méthodes classiques

### Le modèle en cascade (*waterfall*)

Les phases se suivent sans retour en arrière ; chacune produit l'entrée de la suivante :

**Besoins → Analyse (cahier des charges) → Conception → Réalisation → Validation (tests) → Déploiement → Maintenance**

- **Avantage :** simple, prévisible, bien documenté.
- **Inconvénient :** le client voit le produit **à la fin**. Un besoin mal compris ou qui change coûte très cher.
- **Pour :** un projet simple, aux besoins clairs, complets et stables (ou déjà réalisé ailleurs).

### Le cycle en V

Une cascade où **chaque phase de conception a sa phase de test en face** :

```
Expression du besoin ─────────────────────── Recette (le client valide)
   Cahier des charges ─────────────── Tests de validation
      Conception générale ─────── Tests d'intégration
         Conception détaillée ── Tests unitaires
                     Réalisation (code)
```

- **Branche descendante :** on détaille le produit. **Branche montante :** on vérifie, du plus petit (la
  fonction) au plus grand (le besoin du client).
- **Avantage :** les tests sont prévus dès la conception.
- **Inconvénient :** comme la cascade, peu de place au changement.

> Dans notre projet, on retrouve le V à petite échelle : chaque critère d'acceptation (écrit avant le code) est
> vérifié par la recette, chaque fonction de validation par un test unitaire.

### PRINCE2

*PRojects IN Controlled Environments* : méthode très structurée, répandue dans les grandes organisations,
autour de 7 thèmes (justification économique, organisation, qualité, plans, risques, changement, progression).
Vous la rencontrerez peut-être en entreprise ; elle n'est pas utilisée dans ce projet.

## Les méthodes agiles

### Le Manifeste agile (2001)

17 experts du logiciel publient le **Manifeste agile**, avec **4 valeurs**. On valorise davantage :

1. **les individus et leurs interactions** plutôt que les processus et les outils ;
2. **un logiciel opérationnel** plutôt qu'une documentation exhaustive ;
3. **la collaboration avec le client** plutôt que la négociation contractuelle ;
4. **l'adaptation au changement** plutôt que le suivi d'un plan.

Attention : « plutôt que » ne veut pas dire « à la place de ». La documentation reste utile (vous en produisez
beaucoup), mais elle sert le produit, elle ne le remplace pas.

Le manifeste donne aussi **12 principes**, dont : satisfaire le client en livrant tôt et souvent, accueillir le
changement, livrer fréquemment un logiciel qui fonctionne, mesurer l'avancement par le produit qui fonctionne,
rythme soutenable, excellence technique, simplicité, équipe auto-organisée, amélioration continue.

### Les principaux cadres agiles

| Cadre | Idée principale | Voir |
|---|---|---|
| **Scrum** | Des **sprints** de durée fixe, des rôles et des réunions définis | [Page 3](03-scrum.md) |
| **Kanban** | Un **flux** continu visualisé sur un tableau, en limitant le travail en cours | [Page 4](04-kanban-et-outils.md) |
| **Scrumban** | Une équipe Scrum qui utilise un tableau Kanban | Notre façon de travailler |
| **Lean** | Éliminer le gaspillage : *muda* (ce qui n'apporte pas de valeur), *mura* (irrégularité), *muri* (surcharge) | -- |
| **XP** (*eXtreme Programming*) | Pratiques techniques : tests, intégration continue, relecture, programmation en binôme | Nos PR et notre pipeline |

### L'exemple de l'application bancaire

Un client veut une application bancaire avec 10 fonctionnalités.

- **En cascade**, tout est développé puis livré d'un coup. Si le client a changé d'avis entre-temps, il est trop tard.
- **En agile**, l'équipe livre d'abord la connexion sécurisée (sprint 1), puis la consultation du solde
  (sprint 2), puis les virements (sprint 3). Après des tests auprès d'utilisateurs, le client **ajoute**
  l'historique et la gestion des cartes, **retire** la localisation des agences, et remplace le paiement de
  factures par une déconnexion automatique. Rien de tout cela n'avait été codé : le changement ne coûte presque rien.
- Le premier sprint livre un **MVP** (*Minimum Viable Product*, produit minimum viable) : une version
  simple mais utilisable, que le client peut tester tout de suite.

## Comment choisir ?

| Situation | Méthode adaptée |
|---|---|
| Besoins clairs, stables, projet déjà connu | Cascade ou cycle en V |
| Besoins qui vont évoluer, client disponible, besoin de livrer vite | Scrum |
| Flux de demandes de tailles et priorités variables (support, maintenance) | Kanban |
| **Notre projet** : délai court et fixe, client disponible, équipe qui découvre le sujet | **Scrum avec un tableau Kanban (Scrumban)** |

---
**À retenir :** classique = on planifie tout, puis on exécute. Agile = on livre souvent, on écoute le client, on
s'adapte. En agile, le délai est fixe et c'est le périmètre qui varie.
