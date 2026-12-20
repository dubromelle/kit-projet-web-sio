# Nom du projet (à remplacer)

> **Sujet :** une phrase qui décrit l'application (à remplacer).
> **Équipe :** prénom NOM (chef de projet), prénom NOM, ... (à compléter)
> **En ligne :** https://xxxx.infinityfreeapp.com (à compléter en séance 4)

Application web PHP 8.4 / MariaDB 11.4 / Bootstrap 5, réalisée en mode projet en BTS SIO.
Ce dépôt a été créé à partir du modèle `kit-projet-web-sio`.

---

## 1. Démarrage rapide (environnement Docker)

Prérequis : **Docker Desktop** (Windows 11) ou **Docker Engine** (Kubuntu), **Git** et **VS Code**.
Guide détaillé, pas à pas : [docs/guides/installation-docker.md](docs/guides/installation-docker.md).

```bash
git clone https://github.com/<organisation>/<depot>.git
cd <depot>
docker compose up -d --build
docker compose exec web composer install
```

| Service | Adresse | Identifiants |
|---|---|---|
| Application | http://localhost:8080 | voir comptes ci-dessous |
| phpMyAdmin | http://localhost:8081 | `root` / `root` |
| MariaDB (depuis le poste) | `localhost:3307` | `projet` / `projet` |

### Comptes de démonstration (développement uniquement)

| Identifiant | Mot de passe | Rôle |
|---|---|---|
| `admin.demo` | `Admin-Demo-2026` | admin |
| `user.demo` | `User-Demo-2026` | utilisateur |

Ces mots de passe sont **publics** (dépôt public) : ils sont remplacés avant la mise en production.

### Commandes utiles

| Je veux... | Commande |
|---|---|
| Démarrer | `docker compose up -d` |
| Arrêter (données conservées) | `docker compose stop` |
| Voir l'état des conteneurs | `docker compose ps` |
| Lancer les tests unitaires | `docker compose exec web vendor/bin/phpunit` |
| Recréer la base à partir de `bdd/init.sql` (**efface les données**) | `docker compose down -v` puis `docker compose up -d` |
| Calculer le hash d'un mot de passe | `docker compose exec web php outils/hacher-mot-de-passe.php 'MotDePasse'` |

> **Kubuntu** : ajoutez `-u "$(id -u):$(id -g)"` après `exec` pour Composer, sinon le dossier `vendor/` appartient à root :
> `docker compose exec -u "$(id -u):$(id -g)" web composer install`

---

## 2. Organisation du code

```
├── index.php, connexion.php, deconnexion.php, mentions-legales.php   pages publiques
├── admin/              pages réservées au rôle admin (dont l'EXEMPLE de CRUD : categories.php, categorie.php)
├── espace/             pages réservées au rôle utilisateur
├── includes/
│   ├── securite.php    session, e(), jeton CSRF, exiger_role(), messages flash (à inclure partout)
│   ├── db.php          connexion PDO : db()
│   ├── env.php         lecture du .env (production)
│   ├── validation.php  fonctions de validation (testées par PHPUnit)
│   ├── categories.php  EXEMPLE de fonctions d'accès à une table
│   └── header.php, footer.php   gabarit Bootstrap
├── assets/css/         styles personnalisés
├── bdd/init.sql        création de la base et données de démonstration
├── tests/              tests unitaires PHPUnit
├── outils/             scripts en ligne de commande (non accessibles par le web)
├── docs/projet/        LES DOCUMENTS DU PROJET (à compléter par l'équipe)
├── docs/guides/        guides techniques pas à pas
├── docs/gestion-de-projet/   documentation de référence sur la gestion de projet
├── .github/            pipeline CI/CD, modèles d'issue et de pull request
├── docker-compose.yml, docker/   environnement de développement
└── .htaccess           protection des fichiers sensibles (local et production)
```

---

## 3. Règles de travail de l'équipe

1. **`main` est protégée** : personne ne pousse directement dessus.
2. **Une issue → une branche → une pull request** par fonctionnalité, par document ou par tâche d'environnement.
3. Noms de branches : `feature/...`, `doc/...`, `env/...`, `fix/...` (minuscules, tirets, sans accent).
4. Chaque PR : modèle rempli (recette, sécurité, IA), **pipeline vert**, **relue et approuvée** par un autre membre.
5. La PR contient `Closes #n` : l'issue se ferme et la carte passe en « Terminé » à la fusion.
6. **Aucun secret dans le dépôt** : mots de passe de production dans les secrets GitHub et dans le `.env` du serveur uniquement.
7. **IA autorisée**, rubrique « IA » obligatoire dans chaque PR, jamais de mot de passe ni de donnée personnelle dans une IA.

Guide : [docs/guides/circuit-github.md](docs/guides/circuit-github.md).

---

## 4. Documentation

| Je cherche... | Où |
|---|---|
| Les documents à rédiger, dans l'ordre | [docs/projet/00-LISEZMOI.md](docs/projet/00-LISEZMOI.md) |
| Ajouter une table et ses pages (CRUD) | [docs/guides/ajouter-un-crud.md](docs/guides/ajouter-un-crud.md) |
| Les règles de sécurité, avec exemples | [docs/guides/securite.md](docs/guides/securite.md) |
| Écrire et lancer des tests unitaires | [docs/guides/tests-unitaires.md](docs/guides/tests-unitaires.md) |
| Mettre en ligne (InfinityFree, pipeline) | [docs/guides/mise-en-production.md](docs/guides/mise-en-production.md) |
| Une méthode, un mot de vocabulaire, « je suis bloqué » | [docs/gestion-de-projet/](docs/gestion-de-projet/) |
