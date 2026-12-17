<?php

declare(strict_types=1);

namespace App\Tests\Application\Advertisement;

use App\Factory\AdvertisementFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApplicationTester;

final class LikedCest
{
    public function listOnlyLikedAdvertisements(ApplicationTester $I): void
    {
        $user = UserFactory::createOne();
        $liked = AdvertisementFactory::createOne(['title' => 'Annonce aimée par moi']);
        AdvertisementFactory::createOne(['title' => 'Annonce sans intérêt']);
        $liked->addLikedBy($user);
        $liked->_save();

        $I->amLoggedInAs($user);
        $I->amOnPage('/advertisement/liked');

        $I->seeResponseCodeIsSuccessful();
        $I->see('Annonces préférées', 'h1');
        $I->see('Annonce aimée par moi');
        $I->dontSee('Annonce sans intérêt');
    }

    public function likedAdvertisementsRequireAuthentication(ApplicationTester $I): void
    {
        $I->amOnPage('/advertisement/liked');

        $I->seeCurrentRouteIs('app_login');
    }
}
