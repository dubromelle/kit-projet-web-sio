# Guide : installer l'environnement Docker

Objectif : faire tourner l'application sur **votre** poste, exactement comme chez vos coéquipiers.
Durée : 30 à 60 minutes la première fois. Les SISR de l'équipe vérifient que **tous** les postes fonctionnent.

## 1. Installer les outils

### Windows 11

1. **WSL 2** : ouvrir PowerShell **en administrateur** et lancer `wsl --install`, puis redémarrer.
2. **Docker Desktop** : télécharger sur https://www.docker.com/products/docker-desktop/ , installer en gardant
   l'option « Use WSL 2 ». Lancer Docker Desktop et attendre « Engine running » (en bas à gauche).
3. **Git** : https://git-scm.com/download/win (options par défaut).
4. **VS Code** : https://code.visualstudio.com/ , puis les extensions *PHP Intelephense* et *Container Tools*.

Vérifier dans PowerShell :

```powershell
docker --version
docker compose version
git --version
```

### Kubuntu

```bash
sudo apt update
sudo apt install -y docker.io docker-compose-v2 git
sudo usermod -aG docker $USER      # puis se déconnecter / reconnecter
docker --version && docker compose version
```

VS Code : télécharger le paquet `.deb` sur https://code.visualstudio.com/ puis `sudo apt install ./code_*.deb`.

## 2. Configurer Git (une seule fois par poste)

```bash
git config --global user.name "Prénom Nom"
git config --global user.email "pseudo@users.noreply.github.com"   # adresse noreply : Settings > Emails sur GitHub
git config --global init.defaultBranch main
```

## 3. Récupérer le projet et le lancer

```bash
git clone https://github.com/<organisation>/<depot>.git
cd <depot>
docker compose up -d --build
docker compose ps
```

Résultat attendu : 3 conteneurs `projet_web`, `projet_db` et `projet_pma` à l'état **Up** (ou *running*).

Installer ensuite PHPUnit (une seule fois) :

```bash
docker compose exec web composer install                          # Windows
docker compose exec -u "$(id -u):$(id -g)" web composer install   # Kubuntu
```

## 4. Vérifier

| Vérification | Résultat attendu |
|---|---|
| http://localhost:8080 | Page d'accueil Bootstrap |
| Connexion `admin.demo` / `Admin-Demo-2026` | Page « Administration » |
| http://localhost:8081 (`root` / `root`) | Base `projet` avec les tables `utilisateurs` et `categories` |
| `docker compose exec web vendor/bin/phpunit` | `OK, but there were issues!` avec 2 tests *Incomplete* (normal : test à compléter) |

## 5. Dépannage

| Symptôme | Cause | Solution |
|---|---|---|
| `port is already allocated` | Un autre logiciel utilise 8080, 8081 ou 3307 (XAMPP, autre projet Docker) | Arrêter l'autre logiciel, ou `docker compose down` dans l'autre projet |
| `Cannot connect to the Docker daemon` | Docker Desktop n'est pas lancé (Windows) ou groupe `docker` non pris en compte (Kubuntu) | Lancer Docker Desktop / se reconnecter |
| La page affiche « Connexion à la base impossible » juste après le lancement | MariaDB démarre encore | Attendre 20 secondes et recharger |
| Mes nouvelles tables de `bdd/init.sql` n'apparaissent pas | Le script n'est importé qu'au **premier** lancement | `docker compose down -v` puis `docker compose up -d` (**efface les données locales**) |
| `vendor/bin/phpunit: not found` | Composer pas encore lancé | `docker compose exec web composer install` |
| Kubuntu : `Permission denied` sur `vendor/` | Dossier créé par root | `sudo chown -R $USER vendor` puis relancer avec `-u` |
| Windows : le site est très lent | Projet cloné dans `C:\` et lu depuis WSL | Acceptable pour ce projet ; sinon cloner dans le système de fichiers WSL |
