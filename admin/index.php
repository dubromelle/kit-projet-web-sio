<?php
/** Page réservée au rôle admin. */
require_once __DIR__ . '/../includes/securite.php';
exiger_role('admin');

$nbCategories = (int) db()->query('SELECT COUNT(*) FROM categories')->fetchColumn();
$nbUtilisateurs = (int) db()->query('SELECT COUNT(*) FROM utilisateurs')->fetchColumn();

$titre = 'Administration';
require __DIR__ . '/../includes/header.php';
?>

<h1 class="h3 mb-4">Administration</h1>
<p>Cette page n'est accessible qu'au rôle <strong>admin</strong> : essayez de l'ouvrir avec le compte <code>user.demo</code>.</p>

<div class="row g-3">
    <div class="col-sm-6 col-lg-3">
        <div class="card text-center">
            <div class="card-body">
                <div class="display-6"><?= $nbCategories ?></div>
                <div class="text-muted">catégories</div>
                <a href="/admin/categories.php" class="stretched-link"></a>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card text-center">
            <div class="card-body">
                <div class="display-6"><?= $nbUtilisateurs ?></div>
                <div class="text-muted">utilisateurs</div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
