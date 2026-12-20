# 8. La sécurité et le RGPD dans un projet

## La sécurité dès la conception (*security by design*)

Corriger une faille découverte en production coûte bien plus cher que de l'éviter dès le départ : il faut
trouver la faille, la corriger partout, prévenir les utilisateurs, parfois la CNIL. La sécurité se traite donc
**à chaque étape** du projet :

| Étape | Ce qu'on fait pour la sécurité |
|---|---|
| Cadrage | Identifier les données sensibles, les besoins DICP, les premiers risques (document 06) |
| Cahier des charges | Écrire des exigences de sécurité **vérifiables** |
| User stories | Préciser le **rôle** autorisé dans chaque story, et les cas d'accès refusé |
| Développement | Utiliser les protections du kit dans chaque page ([guide sécurité](../guides/securite.md)) |
| Relecture | Check-list sécurité de la PR |
| Pipeline | Contrôles automatiques avant chaque fusion |
| Mise en production | Secrets hors du dépôt, HTTPS, mots de passe de démonstration remplacés |
| Recette | Tests de sécurité S1 à S7 du cahier de recette |
| Exploitation | Sauvegardes testées, mises à jour |

## Les besoins de sécurité : DICP

| Critère | Question | Exemple de mesure |
|---|---|---|
| **Disponibilité** | Le service est-il accessible quand on en a besoin ? | Sauvegarde, hébergement fiable |
| **Intégrité** | Les données sont-elles exactes, non modifiées sans droit ? | Contrôle des rôles, validation des saisies |
| **Confidentialité** | Seules les personnes autorisées y accèdent-elles ? | Connexion, rôles, HTTPS, mots de passe hachés |
| **Preuve** (traçabilité) | Peut-on savoir qui a fait quoi ? | Historique Git, journal des actions |

## Les attaques les plus courantes sur une application web

L'**OWASP** (*Open Worldwide Application Security Project*) publie le **Top 10** des risques des applications web.
Ceux qui concernent directement votre projet :

| Risque | Exemple | Protection du kit |
|---|---|---|
| **Contrôle d'accès défaillant** | Un utilisateur ouvre une page admin, ou modifie l'`id` dans l'adresse pour voir les données d'un autre | `exiger_role()`, filtre SQL sur l'utilisateur connecté |
| **Injection** (SQL) | `' OR 1=1 --` dans le formulaire de connexion | Requêtes préparées |
| **Injection de script** (XSS) | Un avis contenant `<script>` | `e()` à chaque affichage |
| **Défaillances d'authentification** | Mots de passe faibles, session volée | `password_hash()`, session sécurisée, CSRF |
| **Mauvaise configuration** | Fichier `.env` téléchargeable, erreurs détaillées affichées | `.htaccess`, `APP_ENV=prod` |
| **Données sensibles exposées** | Mot de passe de la base publié sur GitHub | `.env` hors dépôt, secrets GitHub |

## Le RGPD en 6 principes

Le **Règlement général sur la protection des données** (2018) s'applique dès qu'on enregistre une **donnée
personnelle** : une information qui identifie une personne, directement (nom, adresse électronique, photo) ou
indirectement (identifiant, numéro de téléphone, adresse IP).

| Principe | Ce que ça veut dire | Dans votre projet |
|---|---|---|
| **Finalité** | On collecte pour un but précis et annoncé | Écrire la finalité dans le registre (document 06) |
| **Minimisation** | Seulement les données **nécessaires** | Pas de date de naissance si on n'en a pas besoin ; un pseudonyme suffit souvent |
| **Durée de conservation limitée** | On ne garde pas tout pour toujours | Fixer une durée (ex. fin de l'année scolaire) |
| **Sécurité** | Protéger les données | Toutes les protections ci-dessus |
| **Transparence** | Informer les personnes | Page `mentions-legales.php` |
| **Droits des personnes** | Accès, rectification, effacement, opposition | Dire à qui s'adresser |

**Règle absolue dans ce projet :** aucune donnée personnelle **réelle**. Le dépôt est public : jeux d'essai,
captures, tests et démonstrations utilisent des données **inventées**.

Ressources : le site de la **CNIL** (cnil.fr), rubriques « RGPD : par où commencer » et « Mots de passe ».
