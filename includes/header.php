<?php
/**
 * En-tête commun à toutes les pages (gabarit Bootstrap 5).
 * Avant l'inclusion, définir le titre de la page :  $titre = 'Ma page';
 */
$titre = $titre ?? 'Accueil';
$nomApplication = 'Mon application';   // À REMPLACER par le nom de votre projet
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> · <?= e($nomApplication) ?></title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
          integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX"
          crossorigin="anonymous">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

<nav class="navbar navbar-expand-md navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="/"><?= e($nomApplication) ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                aria-controls="menu" aria-expanded="false" aria-label="Afficher le menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="/">Accueil</a></li>
                <?php if (a_le_role('utilisateur')): ?>
                    <li class="nav-item"><a class="nav-link" href="/espace/">Mon espace</a></li>
                <?php endif; ?>
                <?php if (a_le_role('admin')): ?>
                    <li class="nav-item"><a class="nav-link" href="/admin/">Administration</a></li>
                    <li class="nav-item"><a class="nav-link" href="/admin/categories.php">Catégories</a></li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav">
                <?php if (est_connecte()): ?>
                    <li class="nav-item"><span class="navbar-text me-3"><?= e(utilisateur()['nom']) ?></span></li>
                    <li class="nav-item">
                        <!-- Déconnexion en POST avec jeton CSRF : un simple lien ne suffit pas -->
                        <form method="post" action="/deconnexion.php" class="d-inline">
                            <?= champ_csrf() ?>
                            <button type="submit" class="btn btn-outline-light btn-sm mt-1">Se déconnecter</button>
                        </form>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="/connexion.php">Se connecter</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container flex-grow-1">
    <?php foreach (lire_messages_flash() as $message): ?>
        <div class="alert alert-<?= e($message['type']) ?> alert-dismissible fade show" role="alert">
            <?= e($message['texte']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    <?php endforeach; ?>
