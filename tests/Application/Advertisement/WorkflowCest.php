<?php

declare(strict_types=1);

namespace App\Tests\Application\Advertisement;

use App\Entity\Advertisement;
use App\Entity\User;
use App\Factory\AdvertisementFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApplicationTester;

final class WorkflowCest
{
    public function listShowsOnlyPublishedAdvertisements(ApplicationTester $I): void
    {
        $owner = UserFactory::createOne();
        foreach ([Advertisement::STATE_DRAFT, Advertisement::STATE_PUBLISHED, Advertisement::STATE_CLOSED, Advertisement::STATE_ARCHIVED] as $state) {
            AdvertisementFactory::createOne([
                'title' => "Annonce dans l'état $state",
                'owner' => $owner,
                'currentState' => $state,
            ]);
        }

        $I->amLoggedInAs($owner);
        $I->amOnPage('/advertisement');

        $I->seeNumberOfElements('.card', 1);
        $I->see("Annonce dans l'état published", '.card-title');
    }

    public function draftIsVisibleToItsOwner(ApplicationTester $I): void
    {
        $owner = UserFactory::createOne();
        $id = $this->createAdvertisement($owner, Advertisement::STATE_DRAFT)->getId();

        $I->amLoggedInAs($owner);
        $I->amOnPage("/advertisement/$id");

        $I->seeResponseCodeIsSuccessful();
        $I->see('Brouillon', '.badge');
    }

    public function draftIsHiddenFromOtherUsers(ApplicationTester $I): void
    {
        $id = $this->createAdvertisement(UserFactory::createOne(), Advertisement::STATE_DRAFT)->getId();

        $I->amLoggedInAs(UserFactory::createOne());
        $I->amOnPage("/advertisement/$id");

        $I->seeResponseCodeIs(403);
    }

    public function draftIsHiddenFromAnonymousVisitors(ApplicationTester $I): void
    {
        $id = $this->createAdvertisement(UserFactory::createOne(), Advertisement::STATE_DRAFT)->getId();

        $I->amOnPage("/advertisement/$id");

        $I->seeCurrentRouteIs('app_login');
    }

    public function closedAdvertisementIsHiddenFromItsOwner(ApplicationTester $I): void
    {
        $owner = UserFactory::createOne();
        $id = $this->createAdvertisement($owner, Advertisement::STATE_CLOSED)->getId();

        $I->amLoggedInAs($owner);
        $I->amOnPage("/advertisement/$id");
        $I->seeResponseCodeIs(403);

        $I->amOnPage("/advertisement/$id/edit");
        $I->seeResponseCodeIs(403);
    }

    public function draftPageListsOnlyTheUserDrafts(ApplicationTester $I): void
    {
        $owner = UserFactory::createOne();
        AdvertisementFactory::createOne(['title' => 'Mon brouillon', 'owner' => $owner, 'currentState' => Advertisement::STATE_DRAFT]);
        AdvertisementFactory::createOne(['title' => 'Mon annonce publiée', 'owner' => $owner]);
        AdvertisementFactory::createOne(['title' => "Le brouillon d'un autre", 'currentState' => Advertisement::STATE_DRAFT]);

        $I->amLoggedInAs($owner);
        $I->amOnPage('/advertisement/draft');

        $I->seeResponseCodeIsSuccessful();
        $I->see('Mes brouillons', 'h1');
        $I->seeNumberOfElements('.card', 1);
        $I->see('Mon brouillon', '.card-title');
    }

    public function publishDraft(ApplicationTester $I): void
    {
        $owner = UserFactory::createOne();
        $id = $this->createAdvertisement($owner, Advertisement::STATE_DRAFT)->getId();

        $I->amLoggedInAs($owner);
        $I->amOnPage("/advertisement/$id");
        $I->dontSee('Archiver', 'button');
        $I->dontSee('Terminer', 'button');
        $I->click('Publier');

        $I->seeCurrentUrlEquals("/advertisement/$id");
        $I->see("L'annonce a été publiée.", '.alert-success');
        $I->seeInRepository(Advertisement::class, ['id' => $id, 'currentState' => Advertisement::STATE_PUBLISHED]);
    }

    public function archiveThenRepublish(ApplicationTester $I): void
    {
        $owner = UserFactory::createOne();
        $id = $this->createAdvertisement($owner, Advertisement::STATE_PUBLISHED)->getId();

        $I->amLoggedInAs($owner);
        $I->amOnPage("/advertisement/$id");
        $I->dontSee('Publier', 'button');
        $I->click('Archiver');

        $I->see("L'annonce a été archivée.", '.alert-success');
        $I->see('Archivée', '.badge');
        $I->seeInRepository(Advertisement::class, ['id' => $id, 'currentState' => Advertisement::STATE_ARCHIVED]);

        $I->click('Republier');

        $I->see("L'annonce a été publiée.", '.alert-success');
        $I->seeInRepository(Advertisement::class, ['id' => $id, 'currentState' => Advertisement::STATE_PUBLISHED]);
    }

    public function closePublishedAdvertisement(ApplicationTester $I): void
    {
        $owner = UserFactory::createOne();
        $id = $this->createAdvertisement($owner, Advertisement::STATE_PUBLISHED)->getId();

        $I->amLoggedInAs($owner);
        $I->amOnPage("/advertisement/$id");
        $I->click('Terminer');

        $I->seeCurrentRouteIs('app_advertisement_index');
        $I->see("L'annonce a été terminée.", '.alert-success');
        $I->seeInRepository(Advertisement::class, ['id' => $id, 'currentState' => Advertisement::STATE_CLOSED]);
    }

    public function onlyDraftsCanBeDeleted(ApplicationTester $I): void
    {
        $owner = UserFactory::createOne();
        $id = $this->createAdvertisement($owner, Advertisement::STATE_PUBLISHED)->getId();

        $I->amLoggedInAs($owner);
        $I->amOnPage("/advertisement/$id");
        $I->dontSee('Supprimer', 'button');

        $I->sendAjaxPostRequest("/advertisement/$id", ['_token' => 'invalid']);
        $I->seeResponseCodeIs(403);
        $I->seeInRepository(Advertisement::class, ['id' => $id]);
    }

    public function transitionsAreForbiddenToOtherUsers(ApplicationTester $I): void
    {
        $id = $this->createAdvertisement(UserFactory::createOne(), Advertisement::STATE_PUBLISHED)->getId();

        $I->amLoggedInAs(UserFactory::createOne());
        $I->amOnPage("/advertisement/$id");
        $I->dontSee('Archiver', 'button');
        $I->dontSee('Terminer', 'button');

        foreach (['archive', 'close'] as $transition) {
            $I->sendAjaxPostRequest("/advertisement/$id/$transition", ['_token' => 'invalid']);
            $I->seeResponseCodeIs(403);
        }
        $I->seeInRepository(Advertisement::class, ['id' => $id, 'currentState' => Advertisement::STATE_PUBLISHED]);
    }

    private function createAdvertisement(User $owner, string $state): Advertisement
    {
        return AdvertisementFactory::createOne(['owner' => $owner, 'currentState' => $state])->_real();
    }
}
