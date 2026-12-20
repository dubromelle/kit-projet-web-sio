<?php
/** Page réservée au rôle utilisateur. */
require_once __DIR__ . '/../includes/securite.php';
require_once __DIR__ . '/../includes/categories.php';
exiger_role('utilisateur');

$categories = lister_categories();

$titre = 'Mon espace';
require __DIR__ . '/../includes/header.php';
?>

<h1 class="h3 mb-3">Mon espace</h1>
<p>Cette page n'est accessible qu'au rôle <strong>utilisateur</strong>. Ici, l'utilisateur
    consulte les catégories sans pouvoir les modifier.</p>

<ul class="list-group" style="max-width: 600px">
    <?php foreach ($categories as $categorie): ?>
        <li class="list-group-item">
            <strong><?= e($categorie['nom']) ?></strong>
            <?php if ($categorie['description']): ?>
                <br><span class="text-muted small"><?= e($categorie['description']) ?></span>
            <?php endif; ?>
        </li>
    <?php endforeach; ?>
</ul>

<?php require __DIR__ . '/../includes/footer.php'; ?>
