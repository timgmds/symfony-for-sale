<?php

declare(strict_types=1);

namespace App\Tests\Application\Advertisement;

use App\Entity\Advertisement;
use App\Factory\AdvertisementFactory;
use App\Factory\CategoryFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApplicationTester;

final class CRUDCest
{
    public function create(ApplicationTester $I): void
    {
        $category = CategoryFactory::createOne(['name' => 'Informatique']);

        $user = UserFactory::createOne();

        $I->amLoggedInAs($user);
        $I->amOnPage('/advertisement/new');

        $I->seeResponseCodeIsSuccessful();
        $I->see('Créer une nouvelle annonce', 'h1');

        $I->fillField('Titre', 'Ordinateur portable récent');
        $I->fillField('Description', 'Ordinateur portable en très bon état, peu servi.');
        $I->fillField('Prix', '450');
        $I->fillField('Localisation', 'Reims');
        $I->selectOption('Catégorie', 'Informatique');
        $I->click('Enregistrer');

        $I->seeResponseCodeIsSuccessful();
        $I->seeCurrentRouteIs('app_advertisement_draft');
        $I->see('Ordinateur portable récent', '.card-title');
        $I->seeInRepository(Advertisement::class, [
            'title' => 'Ordinateur portable récent',
            'description' => 'Ordinateur portable en très bon état, peu servi.',
            'price' => 450,
            'location' => 'Reims',
            'category' => $category,
            'owner' => $user,
            'currentState' => Advertisement::STATE_DRAFT,
        ]);
    }

    public function createRequiresAuthentication(ApplicationTester $I): void
    {
        $I->amOnPage('/advertisement/new');

        $I->seeCurrentRouteIs('app_login');
        $I->dontSee('Créer une nouvelle annonce', 'h1');
    }

    public function show(ApplicationTester $I): void
    {
        $category = CategoryFactory::createOne(['name' => 'Informatique']);
        $advertisement = AdvertisementFactory::createOne([
            'title' => 'Ordinateur portable récent',
            'description' => 'Ordinateur portable en très bon état, peu servi.',
            'price' => 450,
            'location' => 'Reims',
            'createdAt' => new \DateTimeImmutable('2026-10-15 14:30'),
            'category' => $category,
        ]);

        $I->amOnPage('/advertisement/'.$advertisement->getId());

        $I->seeResponseCodeIsSuccessful();
        $I->seeInTitle('Ordinateur portable récent');
        $I->see('Ordinateur portable récent', 'h1');
        $I->see('Informatique', '.badge');
        $I->see('450 €');
        $I->see('Reims');
        $I->see('15/10/2026 14:30');
        $I->see('Ordinateur portable en très bon état, peu servi.');
        $I->dontSee('Dernière mise à jour');
    }

    public function edit(ApplicationTester $I): void
    {
        $category = CategoryFactory::createOne(['name' => 'Informatique']);
        $newCategory = CategoryFactory::createOne(['name' => 'Téléphonie']);
        $owner = UserFactory::createOne();
        $advertisement = AdvertisementFactory::createOne([
            'title' => 'Ordinateur portable récent',
            'description' => 'Ordinateur portable en très bon état, peu servi.',
            'price' => 450,
            'location' => 'Reims',
            'category' => $category,
            'owner' => $owner,
        ]);

        $I->amLoggedInAs($owner);
        $I->amOnPage('/advertisement/'.$advertisement->getId().'/edit');

        $I->seeResponseCodeIsSuccessful();
        $I->see("Modifier l'annonce", 'h1');
        $I->seeInField('Titre', 'Ordinateur portable récent');

        $I->fillField('Titre', 'Smartphone reconditionné');
        $I->fillField('Description', 'Smartphone reconditionné avec sa boîte et son chargeur.');
        $I->fillField('Prix', '200');
        $I->fillField('Localisation', 'Épernay');
        $I->selectOption('Catégorie', 'Téléphonie');
        $I->click('Mettre à jour');

        $I->seeResponseCodeIsSuccessful();
        $I->seeCurrentRouteIs('app_advertisement_index');
        $I->seeInRepository(Advertisement::class, [
            'id' => $advertisement->getId(),
            'title' => 'Smartphone reconditionné',
            'description' => 'Smartphone reconditionné avec sa boîte et son chargeur.',
            'price' => 200,
            'location' => 'Épernay',
            'category' => $newCategory,
        ]);
        $I->dontSeeInRepository(Advertisement::class, ['title' => 'Ordinateur portable récent']);
    }

    public function delete(ApplicationTester $I): void
    {
        $owner = UserFactory::createOne();
        $advertisement = AdvertisementFactory::createOne([
            'owner' => $owner,
            'currentState' => Advertisement::STATE_DRAFT,
        ]);
        $id = $advertisement->getId();

        $I->amLoggedInAs($owner);
        $I->amOnPage('/advertisement/'.$id);
        $I->click('Supprimer');

        $I->seeResponseCodeIsSuccessful();
        $I->seeCurrentRouteIs('app_advertisement_index');
        $I->dontSeeInRepository(Advertisement::class, ['id' => $id]);
    }

    public function editByAnotherUserIsForbidden(ApplicationTester $I): void
    {
        $advertisement = AdvertisementFactory::createOne();

        $I->amLoggedInAs(UserFactory::createOne());
        $I->amOnPage('/advertisement/'.$advertisement->getId());
        $I->dontSee('Modifier', '.btn');

        $I->amOnPage('/advertisement/'.$advertisement->getId().'/edit');
        $I->seeResponseCodeIs(403);
    }

    public function deleteByAnotherUserIsForbidden(ApplicationTester $I): void
    {
        $advertisement = AdvertisementFactory::createOne();
        $id = $advertisement->getId();

        $I->amLoggedInAs(UserFactory::createOne());
        $I->amOnPage('/advertisement/'.$id);
        $I->dontSee('Supprimer', 'button');

        $I->sendAjaxPostRequest('/advertisement/'.$id, ['_token' => 'invalid']);
        $I->seeResponseCodeIs(403);
        $I->seeInRepository(Advertisement::class, ['id' => $id]);
    }
}
