<?php
/**
 * EXEMPLE DE CRUD (1/2) : liste des catégories et suppression.
 * Le formulaire d'ajout et de modification est dans categorie.php.
 * Guide pas à pas pour l'adapter : docs/guides/ajouter-un-crud.md
 */
require_once __DIR__ . '/../includes/securite.php';
require_once __DIR__ . '/../includes/categories.php';
exiger_role('admin');

// Suppression : toujours en POST, jamais par un simple lien (GET)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'supprimer') {
    verifier_csrf();
    $id = (int) ($_POST['id'] ?? 0);
    if (trouver_categorie($id)) {
        supprimer_categorie($id);
        message_flash('success', 'Catégorie supprimée.');
    } else {
        message_flash('danger', 'Catégorie introuvable.');
    }
    rediriger('/admin/categories.php');
}

$categories = lister_categories();

$titre = 'Catégories';
require __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Catégories</h1>
    <a href="/admin/categorie.php" class="btn btn-primary">Ajouter une catégorie</a>
</div>

<?php if (!$categories): ?>
    <div class="alert alert-info">Aucune catégorie pour l'instant.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover bg-white border">
            <thead class="table-light">
                <tr>
                    <th>Nom</th>
                    <th>Description</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $categorie): ?>
                    <tr>
                        <!-- e() protège contre le XSS : TOUJOURS l'utiliser pour afficher une donnée -->
                        <td><?= e($categorie['nom']) ?></td>
                        <td><?= e($categorie['description']) ?></td>
                        <td class="text-end">
                            <a href="/admin/categorie.php?id=<?= (int) $categorie['id'] ?>"
                               class="btn btn-sm btn-outline-secondary">Modifier</a>
                            <form method="post" class="d-inline"
                                  onsubmit="return confirm('Supprimer cette catégorie ?');">
                                <?= champ_csrf() ?>
                                <input type="hidden" name="action" value="supprimer">
                                <input type="hidden" name="id" value="<?= (int) $categorie['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
