<?php

declare(strict_types=1);

namespace App\Tests\Application\Advertisement;

use App\Factory\AdvertisementFactory;
use App\Tests\Support\ApplicationTester;

final class ListCest
{
    public function emptyList(ApplicationTester $I): void
    {
        $I->amOnPage('/advertisement');

        $I->seeResponseCodeIsSuccessful();
        $I->seeInTitle('Liste des annonces');
        $I->see('Toutes les annonces', 'h1');
        $I->see("Aucune annonce n'est disponible pour le moment.");
        $I->dontSeeElement('.card');
        $I->dontSeeElement('.pagination');
    }

    public function listWithPagination(ApplicationTester $I): void
    {
        AdvertisementFactory::createMany(20);

        $I->amOnPage('/advertisement');

        $I->seeResponseCodeIsSuccessful();
        $I->see('Toutes les annonces', 'h1');
        $I->seeNumberOfElements('.card', 15);
        $I->seeElement('.pagination');
        $I->see('Suivant', '.pagination a[rel="next"]');

        $I->click('.pagination a[rel="next"]');

        $I->seeResponseCodeIsSuccessful();
        $I->seeCurrentUrlEquals('/advertisement?page=2');
        $I->seeNumberOfElements('.card', 5);
        $I->see('Précédent', '.pagination');
    }
}
