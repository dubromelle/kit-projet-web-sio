<?php
require_once __DIR__ . '/includes/securite.php';

$titre = 'Accueil';
require __DIR__ . '/includes/header.php';
?>

<div class="p-5 mb-4 bg-white rounded-3 border">
    <h1 class="display-6">Bienvenue</h1>
    <p class="lead">Page d'accueil publique : remplacez ce texte par la présentation de votre application.</p>
    <?php if (!est_connecte()): ?>
        <a class="btn btn-primary" href="/connexion.php">Se connecter</a>
    <?php elseif (a_le_role('admin')): ?>
        <a class="btn btn-primary" href="/admin/">Aller à l'administration</a>
    <?php else: ?>
        <a class="btn btn-primary" href="/espace/">Aller à mon espace</a>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
