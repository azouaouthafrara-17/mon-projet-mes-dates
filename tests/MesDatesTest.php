
<?php

require_once __DIR__ . '/../src/MesDates.php';

use App\UPJVMesDates;
use PHPUnit\Framework\TestCase;

final class MesDatesTest extends TestCase
{
    public function testDemainRetourneUnJsonValide(): void
    {
        $objet = new UPJVMesDates();

        $resultat = $objet->demain();

        self::assertIsString($resultat);
        self::assertJson($resultat);
    }

    public function testDemainRetourneLaBonneDate(): void
    {
        $objet = new UPJVMesDates();

        $resultat = $objet->demain();

        $donnees = json_decode($resultat, true);

        $dateAttendue = (new DateTime('tomorrow'))->format('d-m-Y');

        self::assertSame($dateAttendue, $donnees['demain']);
    }
}
