<?php
/**
 * EXEMPLE COMPLET de tests unitaires (à garder comme modèle).
 *
 * Lancer les tests :
 *   docker compose exec web vendor/bin/phpunit
 *
 * Règles :
 *   - un fichier de test par fichier de fonctions : validation.php -> ValidationTest.php ;
 *   - le nom de chaque méthode de test commence par « test » ;
 *   - les valeurs attendues se calculent À LA MAIN avant d'écrire le test.
 */
use PHPUnit\Framework\TestCase;

final class ValidationTest extends TestCase
{
    // ---- nettoyer_texte() -------------------------------------------------

    public function testNettoyerTexteSupprimeLesEspacesInutiles(): void
    {
        // assertSame(valeur attendue, valeur obtenue)
        $this->assertSame('Salle B12', nettoyer_texte('   Salle    B12  '));
    }

    // ---- valider_nom_categorie() -------------------------------------------

    public function testNomCategorieValideNeDonneAucuneErreur(): void
    {
        $this->assertSame([], valider_nom_categorie('Informatique'));
    }

    public function testNomCategorieVideEstRefuse(): void
    {
        $this->assertSame(['Le nom est obligatoire.'], valider_nom_categorie('   '));
    }

    public function testNomCategorieTropCourtEstRefuse(): void
    {
        $this->assertCount(1, valider_nom_categorie('A'));
    }

    public function testNomCategorieDe50CaracteresEstAccepteEt51Refuse(): void
    {
        // Cas limites : on teste juste à la limite et juste au-dessus
        $this->assertSame([], valider_nom_categorie(str_repeat('a', 50)));
        $this->assertCount(1, valider_nom_categorie(str_repeat('a', 51)));
    }

    // ---- est_mot_de_passe_robuste() ----------------------------------------

    public function testMotDePasseRobusteEstAccepte(): void
    {
        $this->assertTrue(est_mot_de_passe_robuste('Projet-SIO-2026'));
    }

    public function testMotsDePasseFaiblesSontRefuses(): void
    {
        $this->assertFalse(est_mot_de_passe_robuste('Court-1'), 'moins de 12 caractères');
        $this->assertFalse(est_mot_de_passe_robuste('motdepasse-sio-2026'), 'pas de majuscule');
        $this->assertFalse(est_mot_de_passe_robuste('MotDePasseSioDeux'), 'ni chiffre ni caractère spécial');
    }
}
