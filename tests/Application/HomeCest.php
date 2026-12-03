<?php

declare(strict_types=1);

namespace App\Tests\Application;

use App\Tests\Support\ApplicationTester;

final class HomeCest
{
    public function redirectToAdvertisementList(ApplicationTester $I): void
    {
        $I->stopFollowingRedirects();
        $I->amOnPage('/');

        $I->seeResponseCodeIsRedirection();
        $I->followRedirect();
        $I->seeCurrentRouteIs('app_advertisement_index');
        $I->seeResponseCodeIsSuccessful();
    }
}
