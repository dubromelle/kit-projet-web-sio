<?php
/**
 * EXEMPLE DE CRUD (2/2) : formulaire d'ajout ET de modification.
 *   /admin/categorie.php        -> ajout
 *   /admin/categorie.php?id=3   -> modification de la catégorie 3
 */
require_once __DIR__ . '/../includes/securite.php';
require_once __DIR__ . '/../includes/categories.php';
require_once __DIR__ . '/../includes/validation.php';
exiger_role('admin');

$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$categorie = ['nom' => '', 'description' => ''];

if ($id !== null) {
    $categorie = trouver_categorie($id);
    if (!$categorie) {
        message_flash('danger', 'Catégorie introuvable.');
        rediriger('/admin/categories.php');
    }
}

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_csrf();

    // 1. Récupérer et nettoyer les saisies
    $categorie['nom'] = nettoyer_texte($_POST['nom'] ?? '');
    $categorie['description'] = nettoyer_texte($_POST['description'] ?? '');

    // 2. Valider (fonctions testées par PHPUnit)
    $erreurs = valider_nom_categorie($categorie['nom']);
    if (!$erreurs && nom_categorie_existe($categorie['nom'], $id)) {
        $erreurs[] = 'Ce nom de catégorie existe déjà.';
    }
    if (mb_strlen($categorie['description']) > 255) {
        $erreurs[] = 'La description ne doit pas dépasser 255 caractères.';
    }

    // 3. Enregistrer si tout est correct, puis rediriger (évite le double envoi)
    if (!$erreurs) {
        $description = $categorie['description'] === '' ? null : $categorie['description'];
        if ($id === null) {
            ajouter_categorie($categorie['nom'], $description);
            message_flash('success', 'Catégorie ajoutée.');
        } else {
            modifier_categorie($id, $categorie['nom'], $description);
            message_flash('success', 'Catégorie modifiée.');
        }
        rediriger('/admin/categories.php');
    }
}

$titre = $id === null ? 'Ajouter une catégorie' : 'Modifier une catégorie';
require __DIR__ . '/../includes/header.php';
?>

<h1 class="h3 mb-3"><?= e($titre) ?></h1>

<?php if ($erreurs): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= e($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" class="bg-white border rounded p-4" style="max-width: 600px">
    <?= champ_csrf() ?>
    <div class="mb-3">
        <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="nom" name="nom" maxlength="50" required
               value="<?= e($categorie['nom']) ?>">
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" id="description" name="description" rows="3"
                  maxlength="255"><?= e($categorie['description']) ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="/admin/categories.php" class="btn btn-link">Annuler</a>
</form>

<?php require __DIR__ . '/../includes/footer.php'; ?>
