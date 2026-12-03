<?php

declare(strict_types=1);

namespace App\Tests\Application\Advertisement;

use App\Factory\AdvertisementFactory;
use App\Tests\Support\ApplicationTester;

final class SearchCest
{
    public function _before(ApplicationTester $I): void
    {
        AdvertisementFactory::createOne([
            'title' => 'Guitare électrique',
            'description' => 'Très bon état, quelques rayures sur le manche.',
        ]);
        AdvertisementFactory::createOne([
            'title' => 'Ampli à lampes',
            'description' => 'Idéal pour une GUITARE ou une basse.',
        ]);
        AdvertisementFactory::createOne([
            'title' => 'Vélo de course',
            'description' => 'Cadre carbone, taille M.',
        ]);
    }

    public function searchFromNavbar(ApplicationTester $I): void
    {
        $I->amOnPage('/advertisement');

        $I->submitForm('form[role="search"]', ['search' => 'guitare']);

        $I->seeResponseCodeIsSuccessful();
        $I->seeCurrentUrlEquals('/advertisement?search=guitare');
        $I->seeInField('search', 'guitare');
    }

    public function searchInTitleAndDescriptionIgnoringCase(ApplicationTester $I): void
    {
        $I->amOnPage('/advertisement?search=gUiTaRe');

        $I->seeResponseCodeIsSuccessful();
        $I->seeInTitle('Résultats pour « gUiTaRe »');
        $I->see('Annonces correspondant à « gUiTaRe »', 'h1');
        $I->seeNumberOfElements('.card', 2);
        $I->see('Guitare électrique', '.card-title');
        $I->see('Ampli à lampes', '.card-title');
        $I->dontSee('Vélo de course');
    }

    public function searchWithoutResult(ApplicationTester $I): void
    {
        $I->amOnPage('/advertisement?search=trottinette');

        $I->seeResponseCodeIsSuccessful();
        $I->see('Annonces correspondant à « trottinette »', 'h1');
        $I->dontSeeElement('.card');
        $I->see("Aucune annonce n'est disponible pour le moment.");
    }

    public function emptySearchListsEverything(ApplicationTester $I): void
    {
        $I->amOnPage('/advertisement?search=');

        $I->seeResponseCodeIsSuccessful();
        $I->seeInTitle('Liste des annonces');
        $I->see('Toutes les annonces', 'h1');
        $I->seeNumberOfElements('.card', 3);
    }
}
