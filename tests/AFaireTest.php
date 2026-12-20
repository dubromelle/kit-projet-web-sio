<?php
/**
 * À COMPLÉTER : tests de est_email_valide() (includes/validation.php).
 *
 * 1. Prévoir à la main 2 adresses valides et 3 adresses invalides
 *    (sans @, sans domaine, avec un espace...).
 * 2. Remplacer markTestIncomplete() par vos assertions :
 *        $this->assertTrue(est_email_valide('...'));
 *        $this->assertFalse(est_email_valide('...'));
 * 3. Lancer les tests : docker compose exec web vendor/bin/phpunit
 *
 * Tant que ce test est « incomplet », PHPUnit affiche un I mais le pipeline reste vert.
 */
use PHPUnit\Framework\TestCase;

final class AFaireTest extends TestCase
{
    public function testAdressesEmailValides(): void
    {
        $this->markTestIncomplete('À compléter : 2 adresses valides.');
    }

    public function testAdressesEmailInvalides(): void
    {
        $this->markTestIncomplete('À compléter : 3 adresses invalides.');
    }
}
