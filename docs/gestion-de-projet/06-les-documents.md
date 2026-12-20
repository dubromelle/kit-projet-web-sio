# 6. Les documents du projet

En entreprise, un projet informatique produit beaucoup de documents. Leurs noms varient selon la taille du
projet et la méthode, mais on retrouve toujours **quatre familles**. Notre projet en garde une version **allégée**.

| Famille | En entreprise | Dans notre projet |
|---|---|---|
| **Cadrage** | Note de cadrage ou charte projet ; cahier des charges ; spécifications fonctionnelles détaillées (en agile : backlog et user stories) | 01 Note de cadrage, 02 Cahier des charges, 03 User stories |
| **Conception** | Dossier d'architecture technique ; spécifications techniques (MCD, MLD, API) ; maquettes | 04 Maquettes, 05 Modèle de données, `README.md` (architecture) |
| **Qualité et recette** | Plan de recette ; cahier de recette ; suivi des anomalies ; procès-verbal (PV) de recette | 07 Cahier de recette, issues « Anomalie », bilan de recette |
| **Exploitation** | Plan de mise en production ; dossier d'exploitation ; documentation utilisateur ; bilan de fin de projet | 09 Fiche d'exploitation, 08 Documentation utilisateur, comptes rendus et rétrospectives |
| *Transverse* | Analyse des risques, registre RGPD | 06 Risques et RGPD |

**Qui en est responsable ?** Le besoin (cahier des charges, backlog) appartient à la **MOA** (le client, le PO).
La conception (architecture, données, maquettes) à la **MOE** (l'équipe). La recette est **partagée** : l'équipe
prépare et exécute, le client valide. L'exploitation revient à l'équipe **systèmes** (vos SISR).

## Chaque document en bref

| N° | Document | La question à laquelle il répond | Piège fréquent |
|---|---|---|---|
| 01 | Note de cadrage | **Pourquoi** ce projet, pour qui, avec quoi, pour quand ? | Écrire trois pages : une seule suffit |
| 02 | Cahier des charges | **Quoi** : que doit faire l'application, et dans quelles conditions ? | Décrire la solution technique (le « comment ») au lieu du besoin |
| 03 | User stories | Quels **petits besoins**, dans quel **ordre** ? | Des stories trop grosses (« gérer les réservations ») |
| 04 | Maquettes | À quoi ressemblent les écrans, comment passe-t-on de l'un à l'autre ? | Passer une séance sur un logiciel de dessin : un croquis suffit |
| 05 | Modèle de données | Quelles données, quels liens ? | Oublier les cardinalités ou les règles de gestion |
| 06 | Risques et RGPD | Que peut-il arriver de grave, et comment l'éviter ? | Le remplir une fois et ne plus le relire |
| 07 | Cahier de recette | Comment **prouver** que l'application fait ce qui est demandé ? | Écrire « ça marche » au lieu d'un résultat attendu précis |
| 08 | Documentation utilisateur | Comment un utilisateur s'en sert-il ? | Parler de code ou de base de données |
| 09 | Fiche d'exploitation | Comment la faire tourner, la sauvegarder, la réparer ? | Y écrire un mot de passe |

## Le cahier des charges en détail

C'est le document de référence pour tous : il évite les malentendus et la **dérive du périmètre**
(*scope creep* : le projet grossit sans que le délai ou les moyens suivent).

Une bonne exigence est **nécessaire**, **réalisable** (dans le délai et avec les moyens), **claire** (une seule
interprétation possible), **vérifiable** (on sait comment la tester, sinon ce n'est qu'un souhait) et
**cohérente** (elle ne contredit pas une autre).

| Mauvaise exigence | Pourquoi | Bonne exigence |
|---|---|---|
| « L'application doit être rapide. » | Non vérifiable | « La liste des jeux s'affiche en moins de 2 secondes avec 500 jeux. » |
| « L'application doit être sécurisée. » | Trop vague | « Les mots de passe sont stockés hachés avec `password_hash()`. » |
| « Utiliser une requête SQL avec JOIN pour afficher les emprunts. » | Décrit la solution, pas le besoin | « Le responsable voit la liste des emprunts en cours avec le nom de l'emprunteur. » |

On distingue :
- les **exigences fonctionnelles** : ce que l'application **fait** (ajouter un jeu, réserver une place) ;
- les **exigences non fonctionnelles** : **comment** elle doit se comporter (sécurité, performance,
  ergonomie, accessibilité, compatibilité, maintenabilité, disponibilité).

Pour **recueillir le besoin** : entretien avec le client (préparer ses questions !), atelier ou remue-méninges
en équipe, analyse de l'existant (comment fait-on aujourd'hui ?), présentation de maquettes.

Un cahier des charges professionnel contient aussi les **ressources**, les **délais** et le **budget**.
Dans notre projet, ils sont imposés (votre équipe, 6 séances, outils gratuits) : la note de cadrage suffit.

## Un cas d'utilisation, pour décrire précisément une fonctionnalité

Quand une user story est complexe, on peut détailler son **scénario** :

**Cas d'utilisation : se connecter.** Acteur : l'utilisateur.

1. Le système affiche le formulaire de connexion.
2. L'utilisateur saisit son identifiant et son mot de passe, puis valide.
3. Le système vérifie les informations et affiche la page correspondant au rôle de l'utilisateur.

**Exception 3a :** l'identifiant ou le mot de passe est faux. Le système affiche « Identifiant ou mot de passe
incorrect. » et revient à l'étape 1.

C'est exactement ce que fait `connexion.php` dans le kit : lisez le code en suivant le scénario.
