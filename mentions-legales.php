<?php
require_once __DIR__ . '/includes/securite.php';
$titre = 'Mentions légales';
require __DIR__ . '/includes/header.php';
?>

<h1 class="h3">Mentions légales et données personnelles</h1>
<p class="text-muted">À compléter par l'équipe (voir docs/projet/06-risques-et-rgpd.md).</p>

<h2 class="h5 mt-4">Éditeur du site</h2>
<p>Projet pédagogique réalisé par des étudiants de BTS SIO. <!-- noms de l'équipe, établissement --></p>

<h2 class="h5 mt-4">Hébergement</h2>
<p><!-- nom et adresse de l'hébergeur --></p>

<h2 class="h5 mt-4">Données personnelles collectées</h2>
<ul>
    <li><strong>Quelles données ?</strong> <!-- ex. identifiant, nom --></li>
    <li><strong>Pourquoi ?</strong> <!-- finalité --></li>
    <li><strong>Combien de temps ?</strong> <!-- durée de conservation --></li>
    <li><strong>Vos droits :</strong> accès, rectification et effacement, en écrivant à <!-- contact -->.</li>
</ul>

<?php require __DIR__ . '/includes/footer.php'; ?>
