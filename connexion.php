<?php
/**
 * Page de connexion.
 * Sécurité : requête préparée, password_verify(), message d'erreur unique,
 * nouvel identifiant de session après connexion, jeton CSRF.
 */
require_once __DIR__ . '/includes/securite.php';

if (est_connecte()) {
    rediriger(a_le_role('admin') ? '/admin/' : '/espace/');
}

$identifiant = '';
$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_csrf();

    // Ralentit les attaques par force brute après 5 échecs
    $_SESSION['echecs_connexion'] = $_SESSION['echecs_connexion'] ?? 0;
    if ($_SESSION['echecs_connexion'] >= 5) {
        sleep(2);
    }

    $identifiant = trim($_POST['identifiant'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    $requete = db()->prepare('SELECT id, identifiant, mot_de_passe, nom, role FROM utilisateurs WHERE identifiant = :identifiant');
    $requete->execute(['identifiant' => $identifiant]);
    $compte = $requete->fetch();

    if ($compte && password_verify($motDePasse, $compte['mot_de_passe'])) {
        session_regenerate_id(true);           // évite la fixation de session
        $_SESSION['echecs_connexion'] = 0;
        $_SESSION['utilisateur'] = [
            'id'          => (int) $compte['id'],
            'identifiant' => $compte['identifiant'],
            'nom'         => $compte['nom'],
            'role'        => $compte['role'],
        ];
        message_flash('success', 'Bonjour ' . $compte['nom'] . ', vous êtes connecté.');
        rediriger($compte['role'] === 'admin' ? '/admin/' : '/espace/');
    }

    $_SESSION['echecs_connexion']++;
    // Même message que l'identifiant existe ou non : on ne renseigne pas l'attaquant
    $erreur = 'Identifiant ou mot de passe incorrect.';
}

$titre = 'Connexion';
require __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h1 class="h4 mb-3">Connexion</h1>
                <?php if ($erreur): ?>
                    <div class="alert alert-danger"><?= e($erreur) ?></div>
                <?php endif; ?>
                <form method="post" novalidate>
                    <?= champ_csrf() ?>
                    <div class="mb-3">
                        <label for="identifiant" class="form-label">Identifiant</label>
                        <input type="text" class="form-control" id="identifiant" name="identifiant"
                               value="<?= e($identifiant) ?>" required autofocus autocomplete="username">
                    </div>
                    <div class="mb-3">
                        <label for="mot_de_passe" class="form-label">Mot de passe</label>
                        <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe"
                               required autocomplete="current-password">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Se connecter</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
