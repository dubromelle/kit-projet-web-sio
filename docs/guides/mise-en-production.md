# Guide : mettre l'application en production (InfinityFree + pipeline)

Missions principalement **SISR** (séances 3 à 5), avec un SLAM en relecture.
**Règle absolue : aucun mot de passe de production ne s'écrit nulle part** (dépôt, issue, Teams, compte rendu, IA).

## Vue d'ensemble

```mermaid
flowchart LR
    PR[Pull request] -->|job verifier| V{php -l + PHPUnit}
    V -->|rouge| X[Fusion bloquée]
    V -->|vert + relecture| M[Fusion sur main]
    M -->|job verifier puis deployer| FTP[Envoi FTP vers InfinityFree]
    FTP --> S[Site en ligne]
```

## Séance 3 : l'intégration continue (CI)

Le fichier `.github/workflows/pipeline.yml` est fourni. Le job `verifier` tourne déjà à chaque PR.

1. Onglet **Actions** du dépôt : vérifier qu'un pipeline a tourné et qu'il est vert.
2. **Le rendre obligatoire** : *Settings > Rules > Rulesets* > règle de `main` > cocher
   **Require status checks to pass** > *Add checks* > `verifier`. Enregistrer.
3. **Prouver qu'il bloque** : créer une branche `test/ci-rouge`, retirer un `;` dans `index.php`, ouvrir une PR.
   Le pipeline est rouge et le bouton de fusion est bloqué. Fermer la PR **sans fusionner** et supprimer la branche.

## Séance 4 : l'hébergement et le déploiement continu (CD)

### 4.1 Créer l'hébergement (chef de projet, avec son adresse @edouardgand.fr)

1. Créer un compte sur https://www.infinityfree.com , puis **Create Account** (hébergement) avec un sous-domaine
   gratuit (lettres, chiffres et tirets, **pas de tiret bas**).
2. Panneau de contrôle > **MySQL Databases** : créer une base, et choisir **MariaDB 11.4** si le choix est proposé.
   Noter (dans le gestionnaire de mots de passe, pas ailleurs) : hôte `sqlXXX.infinityfree.com`, nom de la base,
   utilisateur, mot de passe.
3. Activer le **SSL** gratuit (rubrique *SSL Certificates*) pour avoir le HTTPS.

### 4.2 Créer la base de production

1. Ouvrir **phpMyAdmin** depuis le panneau InfinityFree.
2. Avant d'importer, **remplacer les mots de passe de démonstration** :
   - calculer un hash en local : `docker compose exec web php outils/hacher-mot-de-passe.php 'NouveauMotDePasse!'` ;
   - dans une **copie locale** de `bdd/init.sql` (qui ne sera pas commitée), remplacer les deux hash ;
   - ou importer `init.sql` tel quel, puis exécuter dans phpMyAdmin :
     `UPDATE utilisateurs SET mot_de_passe = '<hash>' WHERE identifiant = 'admin.demo';` (idem pour `user.demo`).
3. Importer le script (onglet **Importer**). Vérifier les tables.

### 4.3 Déposer le `.env` sur le serveur

1. Copier `.env.example` en `.env` **sur votre poste, hors du dépôt** (le `.gitignore` l'ignore, mais vérifiez avec
   `git status` qu'il n'apparaît pas).
2. Remplir les valeurs de la base de production.
3. Le déposer dans `htdocs/` avec le **gestionnaire de fichiers** d'InfinityFree (*Online File Manager*).
4. Supprimer la copie locale.

### 4.4 Configurer le déploiement

1. *Settings > Secrets and variables > Actions* > onglet **Secrets** > *New repository secret*, trois fois :
   `FTP_SERVER` (ex. `ftpupload.net`), `FTP_USERNAME` (ex. `if0_12345678`), `FTP_PASSWORD`
   (mot de passe du compte d'hébergement, visible dans le panneau InfinityFree).
2. Onglet **Variables** > *New repository variable* : `DEPLOIEMENT_ACTIF` = `true`.
3. *Actions* > **Pipeline** > *Run workflow* sur `main` : les jobs `verifier` puis `deployer` doivent être verts.
   Le premier envoi peut prendre plusieurs minutes.
4. Ouvrir le site en **https://** : page d'accueil, connexion avec le **nouveau** mot de passe.

Ensuite, chaque fusion sur `main` met le site à jour automatiquement.

## Séance 5 : sauvegarde et recette de sécurité

### Sauvegarder et restaurer

1. phpMyAdmin d'InfinityFree > **Exporter** > format SQL > fichier `sauvegarde-AAAA-MM-JJ.sql`.
2. Le ranger **hors du dépôt** (dossier Teams privé de l'équipe).
3. Tester la restauration **en local** : dans phpMyAdmin local (http://localhost:8081), créer une base `restauration`,
   importer le fichier, vérifier les données. Noter le résultat dans la fiche d'exploitation.

### Recette de sécurité en ligne

Faire les tests S1 à S7 du [cahier de recette](../projet/07-cahier-de-recette.md) sur le site en ligne.

## Dépannage

| Symptôme | Cause probable | Solution |
|---|---|---|
| `deployer` n'apparaît pas ou est *skipped* | Variable `DEPLOIEMENT_ACTIF` absente, ou exécution sur une PR | Créer la variable ; le déploiement ne se fait que sur `main` |
| `deployer` rouge : `530 Login authentication failed` | Secret FTP incorrect | Recopier les valeurs du panneau InfinityFree |
| `deployer` rouge : délai dépassé | Serveur FTP lent | *Re-run jobs* |
| « Service momentanément indisponible. » | `.env` absent ou valeurs fausses | Vérifier le fichier dans `htdocs/` |
| Erreur à l'import SQL | Base créée en MySQL 8 au lieu de MariaDB | Lire le message ; demander de l'aide à l'enseignant |
| Le site affiche encore l'ancienne version | Cache du navigateur | Ctrl + F5 |
