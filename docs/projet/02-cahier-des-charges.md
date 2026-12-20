# 02 · Cahier des charges

> **À quoi sert ce document ?** Il décrit **ce que** l'application doit faire (besoins fonctionnels) et **dans quelles conditions**
> (besoins non fonctionnels : sécurité, performances, compatibilité...). Il ne décrit pas **comment** on la programme.
> Il sert de référence pour la recette : tout ce qui est écrit ici sera vérifié.

## 1. Présentation

> Reprenez en 3 lignes le projet, le contexte et les objectifs de la note de cadrage.

## 2. Les utilisateurs et leurs droits

| Rôle | Qui est-ce ? | Ce qu'il peut faire | Ce qu'il ne peut pas faire |
|---|---|---|---|
| Visiteur (non connecté) | | Voir l'accueil, se connecter | Tout le reste |
| utilisateur | | | |
| admin | | | |

## 3. Besoins fonctionnels

> Une ligne par fonctionnalité. **Priorité MoSCoW** : M = indispensable (Must), S = important (Should),
> C = si on a le temps (Could), W = pas cette fois (Won't). Visez 5 à 7 « M » réalistes en 3 sprints.

| N° | Fonctionnalité | Rôle | Priorité |
|---|---|---|---|
| F1 | Se connecter et se déconnecter | tous | M (fourni par le kit) |
| F2 | <!-- ex. Gérer les salles (ajouter, modifier, supprimer) --> | admin | M |
| F3 | | | |
| F4 | | | |
| F5 | | | |

## 4. Données manipulées

> Quelles informations l'application enregistre-t-elle ? Elles serviront au MCD (document 05).
<!-- Exemple : une salle a un nom, un étage, une capacité ; une réservation a une date, un créneau, une salle, un utilisateur. -->

## 5. Besoins non fonctionnels

| Domaine | Exigence | Comment on la vérifie |
|---|---|---|
| Sécurité | Mots de passe hachés (`password_hash`), jamais stockés en clair | Lecture de la table `utilisateurs` |
| Sécurité | Requêtes préparées, sorties échappées, jeton CSRF sur les formulaires | Relecture des PR, recette de sécurité |
| Sécurité | Chaque page réservée vérifie le rôle | Ouvrir la page avec le mauvais compte : 403 |
| Sécurité | Site en HTTPS, `.env` inaccessible | Recette de sécurité en ligne |
| RGPD | Seules les données nécessaires sont collectées, mentions légales présentes | Document 06 |
| Ergonomie | Utilisable sur ordinateur et téléphone (Bootstrap) | Test en largeur téléphone |
| Compatibilité | Firefox, Chrome, Edge récents | Recette |
| Disponibilité | Site en ligne sur InfinityFree, sauvegarde de la base | Fiche d'exploitation |

## 6. Contraintes techniques

PHP 8.4, MariaDB 11.4, Bootstrap 5, Docker (développement), GitHub (code, tableau, pipeline), InfinityFree (production).

## 7. Livrables attendus

L'application en ligne, le dépôt GitHub, les documents 01 à 09, la soutenance.

---
**Check-list avant la PR :** ☐ chaque fonctionnalité a un rôle et une priorité ☐ au moins 5 « M » ☐ les données sont listées ☐ chaque exigence non fonctionnelle dit comment la vérifier
